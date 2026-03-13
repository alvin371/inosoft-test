import type { NavigationGuardNext, RouteLocationNormalized } from 'vue-router'
import store from '@/store'

export async function masterDataGuard(
  _to: RouteLocationNormalized,
  _from: RouteLocationNormalized,
  next: NavigationGuardNext,
): Promise<void> {
  if (!store.state.master.isBootstrapped) {
    try {
      await store.dispatch('master/bootstrap')
    } catch {
      // bootstrap errors should not block navigation
    }
  }
  next()
}
