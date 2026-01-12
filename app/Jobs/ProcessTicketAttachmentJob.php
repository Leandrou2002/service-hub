<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Notifications\TicketProcessedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class ProcessTicketAttachmentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $ticket = Ticket::query()
            ->with(['detail', 'assignee'])
            ->findOrFail($this->ticketId);

        if (!$ticket->attachment_path || !Storage::exists($ticket->attachment_path)) {
            Log::warning('Ticket sem anexo ou arquivo não encontrado', [
                'ticket_id' => $ticket->id,
                'path' => $ticket->attachment_path,
            ]);
            return;
        }

        // Marca como "processing" enquanto processa
        $ticket->update(['status' => 'processing']);

        try {
            // Limite de segurança: não processar arquivo gigante
            $size = Storage::size($ticket->attachment_path);
            if ($size !== null && $size > 2 * 1024 * 1024) {
                throw new \RuntimeException('Arquivo excede limite de 2MB.');
            }

            $content = Storage::get($ticket->attachment_path);
            $content = is_string($content) ? $content : '';

            $metadata = null;
            $summary = null;

            $extension = strtolower(pathinfo($ticket->attachment_path, PATHINFO_EXTENSION));

            if ($extension === 'json') {
                $decoded = json_decode($content, true, 512, JSON_THROW_ON_ERROR);

                $metadata = $decoded;
                $summary = $this->buildSummaryFromJson($decoded);
            } else {
                // Texto simples: salvar um resumo e um "metadata" básico
                $metadata = ['raw_preview' => mb_substr($content, 0, 500)];
                $summary = 'Anexo de texto processado (prévia armazenada em metadata).';
            }

            $ticket->detail()->update([
                'metadata_json' => $metadata,
                'technical_summary' => $summary,
                'enriched_at' => now(),
            ]);

            $ticket->update(['status' => 'done']);

            if ($ticket->assignee) {
                $ticket->assignee->notify(new TicketProcessedNotification($ticket));
            }
        } catch (\Throwable $e) {
            Log::error('Falha ao processar anexo do ticket', [
                'ticket_id' => $ticket->id,
                'error' => $e->getMessage(),
            ]);

            // opcional: marcar como open novamente ou manter processing
            $ticket->update(['status' => 'open']);

            throw $e; // deixa o worker re-tentar conforme tries
        }
    }
    
    private function buildSummaryFromJson(array $data): string
    {
        // Simples, determinístico e seguro (sem “inventar”)
        $keys = array_keys($data);
        $keysPreview = implode(', ', array_slice($keys, 0, 10));

        return 'Anexo JSON processado. Chaves detectadas: ' . ($keysPreview ?: '(sem chaves).');
    }    
}

