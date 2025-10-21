import { describe, it, expect, vi } from 'vitest'
import { mount } from '@vue/test-utils'
import ShoppingList from '../pages/shopping-lists/ShoppingList.vue'

// Mock Inertia
vi.mock('@inertiajs/vue3', () => ({
  Head: { template: '<div></div>' },
  router: {
    post: vi.fn(),
    delete: vi.fn(),
  },
  usePage: () => ({
    props: {
      flash: {}
    }
  })
}))

describe('ShoppingList Component', () => {
  const mockShoppingList = {
    id: 1,
    total: 15.00,
    products: []
  }

  const mockProducts = [
    { id: 1, name: 'Apple', price: 2.50 },
    { id: 2, name: 'Banana', price: 1.25 }
  ]

  it('renders shopping list data', () => {
    const wrapper = mount(ShoppingList, {
      props: {
        shoppingList: mockShoppingList,
        allProducts: mockProducts
      },
      global: {
        stubs: ['AppLayout', 'Head', 'el-card', 'el-form', 'el-form-item', 'el-autocomplete', 'el-input-number', 'el-button', 'el-table', 'el-table-column', 'el-dialog', 'el-input']
      }
    })

    expect(wrapper.vm.shoppingList.id).toBe(1)
    expect(wrapper.vm.allProducts).toEqual(mockProducts)
  })

  it('filters products correctly', () => {
    const wrapper = mount(ShoppingList, {
      props: {
        shoppingList: mockShoppingList,
        allProducts: mockProducts
      },
      global: {
        stubs: ['AppLayout', 'Head', 'el-card', 'el-form', 'el-form-item', 'el-autocomplete', 'el-input-number', 'el-button', 'el-table', 'el-table-column', 'el-dialog', 'el-input']
      }
    })

    const callback = vi.fn()
    wrapper.vm.searchProducts('app', callback)
    
    expect(callback).toHaveBeenCalledWith([
      { id: 1, name: 'Apple', price: 2.50 }
    ])
  })

  it('selects product correctly', () => {
    const wrapper = mount(ShoppingList, {
      props: {
        shoppingList: mockShoppingList,
        allProducts: mockProducts
      },
      global: {
        stubs: ['AppLayout', 'Head', 'el-card', 'el-form', 'el-form-item', 'el-autocomplete', 'el-input-number', 'el-button', 'el-table', 'el-table-column', 'el-dialog', 'el-input']
      }
    })

    const product = { id: 1, name: 'Apple', price: 2.50 }
    wrapper.vm.selectProduct(product)
    
    expect(wrapper.vm.selectedProduct).toEqual(product)
    expect(wrapper.vm.form.productName).toBe('Apple')
  })
})
