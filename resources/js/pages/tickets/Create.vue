<script setup>
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
  projects: Array,
  users: Array,
})

const form = useForm({
  project_id: '',
  title: '',
  description: '',
  assigned_to: '',
  attachment: null,
})

function submit() {
  form.post(route('tickets.store'), {
    forceFormData: true,
  })
}
</script>

<template>
  <div class="p-6 max-w-2xl">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Novo Ticket</h1>
<!--       <Link class="underline" :href="route('tickets.index')">Voltar</Link>
 -->    </div>

    <form class="space-y-4" @submit.prevent="submit">
      <div>
        <label class="block mb-1">Projeto</label>
        <select v-model="form.project_id" class="border p-2 w-full">
          <option value="" disabled>Selecione</option>
          <option v-for="p in projects" :key="p.id" :value="p.id">
            {{ p.name }} ({{ p.company?.name }})
          </option>
        </select>
        <div v-if="form.errors.project_id" class="text-red-600 text-sm">{{ form.errors.project_id }}</div>
      </div>

      <div>
        <label class="block mb-1">Título</label>
        <input v-model="form.title" class="border p-2 w-full" />
        <div v-if="form.errors.title" class="text-red-600 text-sm">{{ form.errors.title }}</div>
      </div>

      <div>
        <label class="block mb-1">Descrição</label>
        <textarea v-model="form.description" class="border p-2 w-full" rows="4"></textarea>
        <div v-if="form.errors.description" class="text-red-600 text-sm">{{ form.errors.description }}</div>
      </div>

      <div>
        <label class="block mb-1">Responsável (opcional)</label>
        <select v-model="form.assigned_to" class="border p-2 w-full">
          <option value="">Sem responsável</option>
          <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }} ({{ u.email }})</option>
        </select>
        <div v-if="form.errors.assigned_to" class="text-red-600 text-sm">{{ form.errors.assigned_to }}</div>
      </div>

      <div>
        <label class="block mb-1">Anexo (opcional) — JSON ou Texto</label>
        <input type="file" class="border p-2 w-full" @change="e => form.attachment = e.target.files[0]" />
        <div v-if="form.errors.attachment" class="text-red-600 text-sm">{{ form.errors.attachment }}</div>
      </div>

      <button class="border px-4 py-2" :disabled="form.processing">
        {{ form.processing ? 'Salvando...' : 'Criar Ticket' }}
      </button>
    </form>
  </div>
</template>
