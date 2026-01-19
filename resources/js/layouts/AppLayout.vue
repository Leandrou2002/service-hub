<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import type { BreadcrumbItemType } from '@/types';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">

            <!-- Cards de resumo -->
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                    <div class="text-sm opacity-70">Tickets abertos</div>
                    <div class="mt-2 text-3xl font-semibold">{{ props.stats.tickets_open }}</div>
                    <div class="mt-3">
                        <Link class="underline" href="/tickets">Ver tickets</Link>
                    </div>
                </div>

                <div class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                    <div class="text-sm opacity-70">Em processamento</div>
                    <div class="mt-2 text-3xl font-semibold">{{ props.stats.tickets_processing }}</div>
                </div>

                <div class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                    <div class="text-sm opacity-70">Concluídos</div>
                    <div class="mt-2 text-3xl font-semibold">{{ props.stats.tickets_done }}</div>
                </div>
            </div>

            <!-- Lista de últimos tickets -->
            <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <div class="flex items-center justify-between border-b border-sidebar-border/70 p-4 dark:border-sidebar-border">
                    <div class="font-semibold">Últimos tickets</div>
                    <Link class="underline" :href="route('/tickets/create')">Novo ticket</Link>
                </div>

                <div v-if="props.recentTickets.length === 0" class="p-4 opacity-70">
                    Nenhum ticket ainda.
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-sidebar-border/70 dark:border-sidebar-border">
                                <th class="p-4">#</th>
                                <th class="p-4">Título</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Projeto</th>
                                <th class="p-4">Responsável</th>
                                <th class="p-4"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="t in props.recentTickets" :key="t.id" class="border-b border-sidebar-border/70 dark:border-sidebar-border">
                                <td class="p-4">{{ t.id }}</td>
                                <td class="p-4">{{ t.title }}</td>
                                <td class="p-4">{{ t.status }}</td>
                                <td class="p-4">{{ t.project?.name ?? '-' }}</td>
                                <td class="p-4">{{ t.assignee?.name ?? '-' }}</td>
                                <td class="p-4">
                                    <Link class="underline" :href="`/tickets/${t.id}`">Abrir</Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </AppLayout>
</template>

