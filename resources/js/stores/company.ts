// stores/company.ts
import { defineStore } from 'pinia';
import { ref } from 'vue';

export const useCompanyStore = defineStore('company', () => {
  const activeCompany = ref(null);
  const companies = ref([]);

  function setActiveCompany(company: string) {
    activeCompany.value = company;
  }

  return { activeCompany, companies, setActiveCompany };
});
