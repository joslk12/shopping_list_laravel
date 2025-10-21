<template>
    <Head title="Products" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="mb-6 flex justify-between items-center">
                <h1 class="text-2xl font-bold">Products</h1>
                <el-button type="primary" @click="openDialog()">
                    New Product
                </el-button>
            </div>

            <el-table :data="products" style="width: 100%">
                <el-table-column prop="id" label="ID" width="80" />
                <el-table-column prop="name" label="Nombre" />
                <el-table-column prop="price" label="Precio" width="120">
                    <template #default="scope">
                        ${{ scope.row.price.toFixed(2) }}
                    </template>
                </el-table-column>
                <el-table-column label="Actions" width="200">
                    <template #default="scope">
                        <el-button 
                            size="small" 
                            @click="openDialog(scope.row)"
                        >
                            Edit
                        </el-button>
                        <el-button 
                            size="small" 
                            type="danger" 
                            @click="deleteProduct(scope.row.id)"
                        >
                            Delete
                        </el-button>
                    </template>
                </el-table-column>
            </el-table>

            <div v-if="products.length === 0" class="text-center py-12">
                <el-empty description="There are not products registered">
                    <el-button type="primary" @click="openDialog()">
                        Create First Product
                    </el-button>
                </el-empty>
            </div>

            <!-- Dialog para crear/Edit Product -->
            <el-dialog 
                v-model="dialogVisible" 
                :title="editingProduct ? 'Edit Product' : 'New Product'"
                width="400px"
            >
                <el-form :model="form" label-width="80px">
                    <el-form-item label="Name">
                        <el-input v-model="form.name" placeholder="Product Name" />
                    </el-form-item>
                    <el-form-item label="Price">
                        <el-input-number 
                            v-model="form.price" 
                            :min="0" 
                            :precision="2"
                            style="width: 100%"
                        />
                    </el-form-item>
                </el-form>
                
                <template #footer>
                    <el-button @click="dialogVisible = false">Cancelar</el-button>
                    <el-button type="primary" @click="saveProduct">
                        {{ editingProduct ? 'Update' : 'Create' }}
                    </el-button>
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
    created_at: string;
}

const props = defineProps<{
    products: Product[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Products',
        href: '/products',
    },
];

const dialogVisible = ref(false);
const editingProduct = ref<Product | null>(null);
const form = ref({
    name: '',
    price: 0
});

const openDialog = (product?: Product) => {
    if (product) {
        editingProduct.value = product;
        form.value = { name: product.name, price: product.price };
    } else {
        editingProduct.value = null;
        form.value = { name: '', price: 0 };
    }
    dialogVisible.value = true;
};

const saveProduct = () => {
    if (editingProduct.value) {
        router.put(`/products/${editingProduct.value.id}`, form.value);
    } else {
        router.post('/products', form.value);
    }
    dialogVisible.value = false;
};

const deleteProduct = (id: number) => {
    router.delete(`/products/${id}`);
};

onMounted(() => {
    const page = usePage();
    if (page.props.flash?.success) {
        ElMessage.success(page.props.flash.success as string);
    }
});
</script>