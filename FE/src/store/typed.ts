import { useStore } from 'vuex'
import type { Store } from 'vuex'
import type { RootState } from './index'

export function useTypedStore(): Store<RootState> {
  return useStore<RootState>()
}
