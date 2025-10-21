import { describe, it, expect, vi } from 'vitest'
import { mount } from '@vue/test-utils'
import Product from '../pages/products/Product.vue'

// Mock Inertia
vi.mock('@inertiajs/vue3', () => ({
  Head: { template: '<div></div>' },
  router: {
    post: vi.fn(),
    put: vi.fn(),
    delete: vi.fn(),
  },
  usePage: () => ({
    props: {
      flash: {}
    }
  })
}))

describe('Product Component', () => {
  it('renders with products data', () => {
    const mockProducts = [
      {
        id: 1,
        name: 'Apple',
        price: 2.50,
        created_at: '2024-01-01'
      }
    ]

    const wrapper = mount(Product, {
      props: {
        products: mockProducts
      },
      global: {
        stubs: ['AppLayout', 'Head', 'el-button', 'el-table', 'el-table-column', 'el-empty', 'el-dialog', 'el-form', 'el-form-item', 'el-input', 'el-input-number']
      }
    })

    expect(wrapper.vm.products).toEqual(mockProducts)
    expect(wrapper.vm.products[0].name).toBe('Apple')
  })

  it('opens dialog when openDialog is called', async () => {
    const wrapper = mount(Product, {
      props: {
        products: []
      },
      global: {
        stubs: ['AppLayout', 'Head', 'el-button', 'el-table', 'el-table-column', 'el-empty', 'el-dialog', 'el-form', 'el-form-item', 'el-input', 'el-input-number']
      }
    })

    await wrapper.vm.openDialog()
    expect(wrapper.vm.dialogVisible).toBe(true)
  })
})
