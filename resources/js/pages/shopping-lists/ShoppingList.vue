<template>
    <Head title="Shopping List" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-bold">List #{{ shoppingList.id }}</h1>
                <p class="text-lg text-green-600 font-semibold">Total: ${{ shoppingList.total.toFixed(2) }}</p>
            </div>

            <el-card class="mb-6">
                <template #header>
                    <span class="font-semibold">Add Product</span>
                </template>
                
                <el-form :model="form" @submit.prevent="addProduct">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <el-form-item label="Product">
                            <el-autocomplete
                                v-model="form.productName"
                                :fetch-suggestions="searchProducts"
                                placeholder="Search product..."
                                @select="selectProduct"
                                style="width: 100%"
                            >
                                <template #default="{ item }">
                                    <div class="flex justify-between">
                                        <span>{{ item.name }}</span>
                                        <span class="text-gray-500">${{ item.price.toFixed(2) }}</span>
                                    </div>
                                </template>
                                <template #append>
                                    <el-button @click="openNewProductDialog" type="primary">+</el-button>
                                </template>
                            </el-autocomplete>
                        </el-form-item>
                        
                        <el-form-item label="Quantity">
                            <el-input-number 
                                v-model="form.quantity" 
                                :min="1" 
                                style="width: 100%"
                            />
                        </el-form-item>
                        
                        <el-form-item>
                            <el-button 
                                type="primary" 
                                @click="addProduct"
                                :disabled="!selectedProduct"
                                style="width: 100%"
                            >
                                Add
                            </el-button>
                        </el-form-item>
                    </div>
                </el-form>
            </el-card>

            <el-table :data="shoppingList.products" style="width: 100%">
                <el-table-column prop="name" label="Product" />
                <el-table-column label="Unit Price" width="150">
                    <template #default="scope">
                        ${{ scope.row.price.toFixed(2) }}
                    </template>
                </el-table-column>
                <el-table-column prop="pivot.quantity" label="Quantity" width="100" />
                <el-table-column label="Total" width="150">
                    <template #default="scope">
                        ${{ scope.row.pivot.total.toFixed(2) }}
                    </template>
                </el-table-column>
                <el-table-column label="Actions" width="100">
                    <template #default="scope">
                        <el-button 
                            size="small" 
                            type="danger" 
                            @click="removeProduct(scope.row.id)"
                        >
                            Remove
                        </el-button>
                    </template>
                </el-table-column>
            </el-table>


            <el-dialog 
                v-model="newProductDialog" 
                title="Create New Product"
                width="400px"
            >
                <el-form :model="newProductForm" label-width="80px">
                    <el-form-item label="Name">
                        <el-input v-model="newProductForm.name" placeholder="Product name" />
                    </el-form-item>
                    <el-form-item label="Price">
                        <el-input-number 
                            v-model="newProductForm.price" 
                            :min="0" 
                            :precision="2"
                            style="width: 100%"
                        />
                    </el-form-item>
                </el-form>
                
                <template #footer>
                    <el-button @click="newProductDialog = false">Cancel</el-button>
                    <el-button type="primary" @click="createProduct">Create</el-button>
                </template>
            </el-dialog>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import { ElMessage } from 'element-plus';

interface Product {
    id: number;
    name: string;
    price: number;
    pivot?: {
        quantity: number;
        total: number;
    };
}

interface ShoppingList {
    id: number;
    total: number;
    products: Product[];
}

const props = defineProps<{
    shoppingList: ShoppingList;
    allProducts: Product[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Shopping Lists', href: '/dashboard' },
    { title: `List #${props.shoppingList.id}`, href: `/shopping-lists/${props.shoppingList.id}` },
];

const form = ref({
    productName: '',
    quantity: 1
});

const newProductForm = ref({
    name: '',
    price: 0
});

const selectedProduct = ref<Product | null>(null);
const newProductDialog = ref(false);

const searchProducts = (queryString: string, cb: Function) => {
    const results = queryString
        ? props.allProducts.filter(product => 
            product.name.toLowerCase().includes(queryString.toLowerCase())
          )
        : props.allProducts;
    cb(results);
};

const selectProduct = (item: Product) => {
    selectedProduct.value = item;
    form.value.productName = item.name;
};

const addProduct = () => {
    if (!selectedProduct.value) return;
    
    router.post(`/shopping-lists/${props.shoppingList.id}/products`, {
        product_id: selectedProduct.value.id,
        quantity: form.value.quantity
    });
    
    // Reset form
    form.value.productName = '';
    form.value.quantity = 1;
    selectedProduct.value = null;
};

const removeProduct = (productId: number) => {
    router.delete(`/shopping-lists/${props.shoppingList.id}/products/${productId}`);
};

const openNewProductDialog = () => {
    newProductForm.value = { name: form.value.productName, price: 0 };
    newProductDialog.value = true;
};

const createProduct = () => {
    router.post('/products', newProductForm.value, {
        onSuccess: () => {
            newProductDialog.value = false;
        }
    });
};

onMounted(() => {
    const page = usePage();
    if (page.props.flash?.success) {
        ElMessage.success(page.props.flash.success as string);
    }
    
    // Auto-select newly created product
    if (page.props.flash?.newProduct) {
        const newProduct = page.props.flash.newProduct as Product;
        selectedProduct.value = newProduct;
        form.value.productName = newProduct.name;
    }
});
</script>
