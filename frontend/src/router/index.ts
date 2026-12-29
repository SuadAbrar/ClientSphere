import { createRouter, createWebHistory } from 'vue-router'
import { staffNavigation, portalNavigation } from '../navigation'
import { useAppStore } from '../stores/app'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  scrollBehavior: () => ({ top: 0 }),
  routes: [
    { path: '/', redirect: '/staff/dashboard' },
    {
      path: '/staff', component: () => import('../layouts/StaffLayout.vue'),
      children: [
        { path: '', redirect: '/staff/dashboard' },
        ...staffNavigation.flatMap(group => group.items.map(item => ({
          path: item.to.slice('/staff/'.length),
          component: item.to === '/staff/dashboard'
            ? () => import('../views/staff/DashboardView.vue')
            : () => import('../views/ModuleView.vue'),
          meta: { title: item.label, group: group.label }
        })))
      ]
    },
    {
      path: '/portal', component: () => import('../layouts/ClientLayout.vue'),
      children: portalNavigation.map(item => ({
        path: item.to === '/portal' ? '' : item.to.slice('/portal/'.length),
        component: item.to === '/portal'
          ? () => import('../views/client/PortalHomeView.vue')
          : () => import('../views/ModuleView.vue'),
        meta: { title: item.label, group: 'Client portal' }
      }))
    },
    { path: '/:pathMatch(.*)*', component: () => import('../views/NotFoundView.vue'), meta: { title: 'Page not found' } }
  ]
})
router.afterEach(to => {
  useAppStore().closeNavigation()
  document.title = (to.meta.title ? String(to.meta.title) + ' · ' : '') + 'ClientSphere'
})
export default router
