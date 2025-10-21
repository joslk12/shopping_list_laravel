import { describe, it, expect, vi } from 'vitest'
import { mount } from '@vue/test-utils'
import Dashboard from '../pages/Dashboard.vue'

// Mock Inertia
vi.mock('@inertiajs/vue3', () => ({
  Head: { template: '<div></div>' },
  router: {
    post: vi.fn(),
    delete: vi.fn(),
    visit: vi.fn(),
  },
  usePage: () => ({
    props: {
      flash: {}
    }
  })
}))

// Mock routes
vi.mock('../routes', () => ({
  dashboard: () => ({ url: '/dashboard' })
}))

describe('Dashboard Component', () => {
  it('renders with shopping lists data', () => {
    const mockShoppingLists = [
      {
        id: 1,
        total: 25.50,
        created_at: '2024-01-01',
        products: []
      }
    ]

    const wrapper = mount(Dashboard, {
      props: {
        shoppingLists: mockShoppingLists
      },
      global: {
        stubs: ['AppLayout', 'Head', 'el-button', 'el-card', 'el-empty']
      }
    })

    expect(wrapper.vm.shoppingLists).toEqual(mockShoppingLists)
    expect(wrapper.vm.shoppingLists[0].total).toBe(25.50)
  })

  it('handles empty shopping lists', () => {
    const wrapper = mount(Dashboard, {
      props: {
        shoppingLists: []
      },
      global: {
        stubs: ['AppLayout', 'Head', 'el-button', 'el-card', 'el-empty']
      }
    })

    expect(wrapper.vm.shoppingLists).toEqual([])
  })
})
