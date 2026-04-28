import { defineStore } from 'pinia'

export const useCareerStore = defineStore('career', {
    state: () => ({
        selectedTab: 'overview',
        selectedCareer: null,
    }),

    actions: {
        selectCareer(career) {
            this.selectedCareer = career
            this.selectedTab = 'career'
        },
        backToOverview() {
            this.selectedCareer = null
            this.selectedTab = 'overview'
        },
    },

    persist: true, // ⬅️ Keeps state after reload
})
