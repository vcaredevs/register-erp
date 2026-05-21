import { ref, computed, onMounted, watch } from "vue";
const API_URL = import.meta.env.VITE_API_URL;

export function useClients() {
  const clients = ref([]);
  const search = ref("");
  const loading = ref(false);

  const currentPage = ref(1);
  const perPage = ref(10);

  const total = ref(0);
  const totalPages = ref(1);

  const fetchClients = async () => {
    try {
      loading.value = true;

      const response = await fetch(
        `${API_URL}/api/users.php?page=${currentPage.value}&limit=${perPage.value}&search=${search.value}`,
      );

      const result = await response.json();

      clients.value = result.data;
      total.value = result.total;
      totalPages.value = result.totalPages;
    } catch (err) {
      console.error(err);
    } finally {
      loading.value = false;
    }
  };
  watch(search, () => {
    currentPage.value = 1;
    fetchClients();
  });
  watch([currentPage, perPage], () => {
    fetchClients();
  });
  watch(perPage, () => {
    currentPage.value = 1;
  });
  onMounted(() => {
    fetchClients();
  });

  function addClient(formData) {
    const today = new Date().toISOString().slice(0, 10);
    const seq = String(clients.value.length + 1).padStart(3, "0");
    const code = `VCLTCHE${today.replace(/-/g, "").slice(2)}${seq}`;
    clients.value.unshift({
      date: today,
      code,
      name: formData.name,
      mobile: formData.mobile,
      gender: formData.gender || "other",
      area: formData.area || "—",
    });
  }

  function removeClient(code) {
    clients.value = clients.value.filter((c) => c.code !== code);
  }

  return {
    clients,
    search,
    // filteredClients,

    currentPage,
    perPage,
    total,
    totalPages,

    loading,

    addClient,
    removeClient,
    fetchClients
  };
}
