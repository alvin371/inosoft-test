import { createStore } from 'vuex'
import appStore, { type AppState } from './modules/app.store'
import masterStore, { type MasterState } from './modules/master.store'
import inspectionStore, { type InspectionState } from './modules/inspection.store'

export interface RootState {
  app: AppState
  master: MasterState
  inspection: InspectionState
}

const store = createStore<RootState>({
  strict: import.meta.env.DEV,
  modules: {
    app: appStore,
    master: masterStore,
    inspection: inspectionStore,
  },
})

export default store
