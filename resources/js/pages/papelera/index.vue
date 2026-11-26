<script setup>
import { router } from '@inertiajs/vue3'
import { ref } from 'vue'
import SidebarNav from '@/Components/SidebarNav.vue'
import ConfirmarEliminacion from '@/Components/ConfirmarEliminacion.vue'

const props = defineProps({
  items: {
    type: Array,
    default: () => []
  }
})

const detalle = ref(null)

const verMas = (item) => {
  detalle.value = item
}

const restaurar = (item) => {
  detalle.value = null
  router.patch(route('papelera.restaurar', [item.tipo, item.id]), {}, { preserveScroll: true })
}

const ocultando = ref(null)

const ocultar = (item) => {
  ocultando.value = item
}

const confirmarOcultar = () => {
  const item = ocultando.value
  if (!item) return
  ocultando.value = null
  detalle.value = null
  router.patch(route('papelera.ocultar', [item.tipo, item.id]), {}, { preserveScroll: true })
}

const chipTipo = (tipo) => ({
  emprendimiento: 'bg-[#e6f2ef] text-[#1d4b44]',
  necesidad: 'bg-[#fff6d9] text-[#7a5d00]',
  evento: 'bg-indigo-50 text-indigo-700',
  emprendedor: 'bg-slate-100 text-slate-600',
  usuario: 'bg-rose-50 text-rose-700'
}[tipo] || 'bg-slate-100 text-slate-600')

const th = 'px-4 py-3 font-medium'
const td = 'px-4 py-3'
</script>

<template>
  <div class="flex min-h-screen bg-white text-[#0e1729]">
    <SidebarNav />

    <main class="flex-1 ml-64 px-10 py-8 space-y-8">
      <header class="space-y-6">
        <div class="flex h-1 w-24" aria-hidden="true">
          <span class="flex-1 bg-[#f2c230]"></span>
          <span class="flex-1 bg-[#2b9a82]"></span>
          <span class="flex-1 bg-[#1d4b44]"></span>
        </div>

        <div class="border-l-4 border-[#1d4b44] pl-4">
          <h1 class="text-3xl font-medium text-[#0e1729]">PAPELERA</h1>
          <p class="text-sm text-slate-500 mt-1">
            Elementos eliminados. Se pueden restaurar o eliminarlos permanentemente.
          </p>
        </div>
      </header>

      <section class="space-y-4">
        <div class="overflow-x-auto rounded-lg border border-slate-200">
          <table class="w-full table-fixed text-left text-sm">
            <thead>
              <tr class="border-b border-slate-300 bg-slate-100 text-xs text-slate-700">
                <th class="w-[10%] px-4 py-3 font-medium">Tipo</th>
                <th class="w-[24%] px-4 py-3 font-medium">Elemento</th>
                <th class="w-[28%] px-4 py-3 font-medium">Detalle</th>
                <th class="w-[14%] px-4 py-3 font-medium">Eliminado</th>
                <th class="w-[250px] px-4 py-3 text-right font-medium">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="item in items"
                :key="`${item.tipo}-${item.id}`"
                class="border-b border-slate-200 hover:bg-slate-50 transition-colors"
              >
                <td :class="td">
                  <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium" :class="chipTipo(item.tipo)">
                    {{ item.etiqueta }}
                  </span>
                </td>
                <td :class="[td, 'min-w-0 font-semibold']">
                  <div class="truncate" :title="item.nombre || ''">{{ item.nombre || '-' }}</div>
                </td>
                <td :class="[td, 'min-w-0 text-slate-600']">
                  <div class="truncate" :title="item.detalle || ''">{{ item.detalle || '-' }}</div>
                </td>
                <td :class="[td, 'text-slate-500 whitespace-nowrap']">{{ item.eliminadoEl }}</td>
                <td :class="[td, 'whitespace-nowrap']">
                  <div class="flex items-center justify-end gap-2">
                    <button
                      @click="verMas(item)"
                      class="rounded-md border border-[#2b9a82] px-3 py-1.5 text-xs font-medium text-[#1d4b44] hover:bg-[#e6f2ef] focus:outline-none focus:ring-2 focus:ring-[#2b9a82] transition-colors"
                    >
                      Ver más
                    </button>
                    <button
                      @click="restaurar(item)"
                      class="rounded-md border border-[#1d4b44] px-3 py-1.5 text-xs font-medium text-[#1d4b44] hover:bg-[#1d4b44] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#2b9a82] transition-colors"
                    >
                      Restaurar
                    </button>
                    <button
                      @click="ocultar(item)"
                      class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-300 transition-colors"
                    >
                      Ocultar
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="items.length === 0">
                <td colspan="5" class="py-10 text-center text-slate-400">
                  La papelera está vacía.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>

    <!-- Detalle del elemento eliminado -->
    <div
      v-if="detalle"
      class="fixed inset-0 flex items-center justify-center bg-[#0e1729]/70 p-4 z-50"
      @click.self="detalle = null"
    >
      <div
        role="dialog"
        aria-modal="true"
        class="bg-white max-w-2xl w-full p-8 space-y-6 border-l-4 border-[#2b9a82] max-h-[90vh] overflow-y-auto"
      >
        <div class="flex justify-between items-start gap-4">
          <div class="min-w-0">
            <p class="text-xs uppercase tracking-wide text-[#2b9a82] font-medium">Detalle del elemento eliminado</p>
            <h3 class="text-2xl font-medium text-[#0e1729] mt-1 break-words">{{ detalle.nombre || '-' }}</h3>
          </div>
          <button @click="detalle = null" class="text-slate-400 hover:text-slate-700 transition-colors" aria-label="Cerrar">✕</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
          <div v-for="campo in detalle.campos || []" :key="campo.etiqueta" class="min-w-0">
            <p class="text-xs uppercase tracking-wide text-slate-400">{{ campo.etiqueta }}</p>
            <p class="mt-1 text-sm text-[#0e1729] whitespace-pre-line break-words">{{ campo.valor }}</p>
          </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3 pt-2">
          <button
            @click="detalle = null"
            class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 transition-colors"
          >
            Cerrar
          </button>
          <button
            @click="ocultar(detalle)"
            class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-300 transition-colors"
          >
            Ocultar
          </button>
          <button
            @click="restaurar(detalle)"
            class="rounded-md bg-[#1d4b44] px-4 py-2 text-sm font-medium text-white hover:bg-[#163a35] focus:outline-none focus:ring-2 focus:ring-[#2b9a82] transition-colors"
          >
            Restaurar
          </button>
        </div>
      </div>
    </div>

    <ConfirmarEliminacion
      :open="!!ocultando"
      titulo="Ocultar de la papelera"
      :mensaje="`¿Ocultar «${ocultando?.nombre}» de la papelera? El registro se borrará de la papelera.`"
      confirmar-texto="Sí, ocultar"
      @confirmar="confirmarOcultar"
      @cancelar="ocultando = null"
    />
  </div>
</template>
