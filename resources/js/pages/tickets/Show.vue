<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  ticket: Object,
})
</script>

<template>
  <div class="p-6 max-w-3xl">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Ticket #{{ ticket.id }}</h1>
      <Link class="underline" :href="route('tickets.index')">Voltar</Link>
    </div>

    <div class="space-y-2 border p-4 rounded">
      <div><strong>Título:</strong> {{ ticket.title }}</div>
      <div><strong>Status:</strong> {{ ticket.status }}</div>
      <div><strong>Projeto:</strong> {{ ticket.project?.name }} ({{ ticket.project?.company?.name }})</div>
      <div><strong>Criado por:</strong> {{ ticket.creator?.name }}</div>
      <div><strong>Responsável:</strong> {{ ticket.assignee?.name ?? '-' }}</div>
      <div><strong>Possui anexo:</strong> {{ ticket.attachment_path ? 'Sim' : 'Não' }}</div>
    </div>

    <div class="mt-6 border p-4 rounded">
      <h2 class="text-lg font-bold mb-2">TicketDetail</h2>
      <div><strong>Enriquecido em:</strong> {{ ticket.detail?.enriched_at ?? '-' }}</div>
      <div class="mt-2"><strong>Resumo técnico:</strong></div>
      <pre class="border p-3 mt-1 whitespace-pre-wrap">{{ ticket.detail?.technical_summary ?? '-' }}</pre>

      <div class="mt-4"><strong>Metadata (json):</strong></div>
      <pre class="border p-3 mt-1 whitespace-pre-wrap">{{ ticket.detail?.metadata_json ?? '-' }}</pre>
    </div>
  </div>
</template>
