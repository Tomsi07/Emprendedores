<script setup>
import { nextTick, onBeforeUnmount, ref, watch } from 'vue'

const props = defineProps({
  open: { type: Boolean, default: false },
  titulo: { type: String, default: 'Confirmar eliminación' },
  mensaje: { type: String, default: '' },
  confirmarTexto: { type: String, default: 'Sí, eliminar' },
  cancelarTexto: { type: String, default: 'Cancelar' }
})

const emit = defineEmits(['confirmar', 'cancelar'])
const botonCancelar = ref(null)

const alTeclear = (evento) => {
  if (evento.key === 'Escape') emit('cancelar')
}

watch(
  () => props.open,
  async (abierto) => {
    if (abierto) {
      document.addEventListener('keydown', alTeclear)
      await nextTick()
      botonCancelar.value?.focus()
    } else {
      document.removeEventListener('keydown', alTeclear)
    }
  }
)

onBeforeUnmount(() => document.removeEventListener('keydown', alTeclear))
</script>

<template>
  <Teleport to="body">
    <div
      v-if="open"
      class="fixed inset-0 z-[60] flex items-center justify-center bg-[#0e1729]/70 p-4"
      @click.self="emit('cancelar')"
    >
      <div
        role="dialog"
        aria-modal="true"
        :aria-label="titulo"
        class="w-full max-w-md rounded-lg border-t-4 border-rose-500 bg-white p-7 shadow-2xl"
      >
        <div class="flex items-start gap-4">
          <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-600">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5" />
            </svg>
          </span>
          <div class="min-w-0">
            <h3 class="text-lg font-medium text-[#0e1729]">{{ titulo }}</h3>
            <p class="mt-1 text-sm leading-relaxed text-slate-600 break-words">{{ mensaje }}</p>
          </div>
        </div>

        <div class="mt-7 flex justify-end gap-3">
          <button
            ref="botonCancelar"
            type="button"
            @click="emit('cancelar')"
            class="rounded-md border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 transition-colors"
          >
            {{ cancelarTexto }}
          </button>
          <button
            type="button"
            @click="emit('confirmar')"
            class="rounded-md bg-rose-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:ring-offset-2 transition-colors"
          >
            {{ confirmarTexto }}
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>
