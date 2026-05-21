<script setup>
import { ref, computed } from "vue";
import AppTopbar from "./components/ui/AppTopbar.vue";
import ClientsList from "./views/ClientsList.vue";
import CreateClient from "./views/CreateClient.vue";
import { useClients } from "./composables/useClients.js";
import ViewClient from "./views/ViewClient.vue";
import Patientchart from "./views/Patientchart.vue";

const view = ref("list"); // 'list' | 'create'
const activeId = ref(null);
const {
  clients,
  // filteredClients,
  search,

  currentPage,
  perPage,
  totalPages,
  fetchClients
} = useClients();

const topbarPage = computed(() => {
  if (view.value === "list") return "List";
  if (view.value === "create") return "Create";
  if (view.value === "view") return "View";
  if (view.value === "chart") return "Patient Chart";
  return "List";
});

function openView(id) {
  activeId.value = id;
  view.value = "view";
}
function openChart(id) {
  activeId.value = id;
  view.value = "chart";
}
async function handleSave() {
  await fetchClients()   
  view.value = 'list'    
}
</script>

<template>
  <div class="app">
    <AppTopbar
      :current-page="topbarPage"
      :show-back="view !== 'list'"
      @back="view = 'list'"
    />

    <div class="page">
      <ClientsList
        v-if="view === 'list'"
        :clients="clients"
        :search="search"
        :currentPage="currentPage"
        :totalPages="totalPages"
        :perPage="perPage"
        @update:search="search = $event"
        @update:currentPage="currentPage = $event"
        @update:perPage="perPage = $event"
        @new-client="view = 'create'"
        @view-client="openView"
      />

      <CreateClient
        v-else-if="view === 'create'"
        @cancel="view = 'list'"
        @save="handleSave"
      />
      <ViewClient
        v-else-if="view === 'view'"
        :client-id="activeId"
        @back="view = 'list'"
        @edit="view = 'create'"
        @delete="
          (id) => {
            removeClient(id);
            view = 'list';
          }
        "
        @patient-chart="openChart"
      />

      <Patientchart
        v-else-if="view === 'chart'"
        :client-id="activeId"
        @back="view = 'view'"
      />
    </div>
  </div>
</template>
