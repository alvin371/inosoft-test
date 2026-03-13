import type { Module } from 'vuex'
import type { RootState } from '../index'

export interface AppState {
  isSidebarOpen: boolean
  theme: 'light' | 'dark'
}

const appStore: Module<AppState, RootState> = {
  namespaced: true,

  state: (): AppState => ({
    isSidebarOpen: true,
    theme: 'light',
  }),

  mutations: {
    SET_SIDEBAR_OPEN(state, open: boolean) {
      state.isSidebarOpen = open
    },
    SET_THEME(state, theme: 'light' | 'dark') {
      state.theme = theme
    },
  },

  actions: {
    toggleSidebar({ commit, state }) {
      commit('SET_SIDEBAR_OPEN', !state.isSidebarOpen)
    },
  },

  getters: {
    isSidebarOpen: (state) => state.isSidebarOpen,
    theme: (state) => state.theme,
  },
}

export default appStore
