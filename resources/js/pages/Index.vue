<script setup>
import {Head, Link, usePage } from '@inertiajs/vue3'

const props = defineProps({
  tickets: Object,
}) 

const page = usePage()
</script>
<template>
  <div class="p-6">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Tickets</h1>
<!--       <Link class="underline" :href="route('tickets.create')">Novo Ticket</Link>
 -->    </div>

    <div v-if="page.props.flash?.success" class="mb-4 p-3 border">
      {{ page.props.flash.success }}
    </div>

    <div class="border rounded">
      <table class="w-full text-left">
        <thead>
          <tr class="border-b">
            <th class="p-3">#</th>
            <th class="p-3">Título</th>
            <th class="p-3">Status</th>
            <th class="p-3">Projeto</th>
            <th class="p-3">Responsável</th>
            <th class="p-3"></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="t in tickets.data" :key="t.id" class="border-b">
            <td class="p-3">{{ t.id }}</td>
            <td class="p-3">{{ t.title }}</td>
            <td class="p-3">{{ t.status }}</td>
            <td class="p-3">{{ t.project?.name }} ({{ t.project?.company?.name }})</td>
            <td class="p-3">{{ t.assignee?.name ?? '-' }}</td>
            <td class="p-3">
<!--               <Link class="underline" :href="route('tickets.show', t.id)">Ver</Link>
 -->            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="mt-4 flex gap-2">
      <Link
        v-for="link in tickets.links"
        :key="link.url ?? link.label"
        class="px-2 py-1 border"
        :class="{ 'opacity-50 pointer-events-none': !link.url, 'font-bold': link.active }"
        :href="link.url ?? ''"
        v-html="link.label"
      />
    </div>
  </div>
</template>