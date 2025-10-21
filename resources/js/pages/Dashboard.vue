<template>
    <Head title="Shopping Lists" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="mb-6 flex justify-between items-center">
                <h1 class="text-2xl font-bold">My Shopping Lists</h1>
                <el-button type="primary" @click="createList">
                    New Shopping List
                </el-button>
            </div>

            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <el-card v-for="list in shoppingLists" :key="list.id" class="shopping-list-card">
                    <template #header>
                        <div class="flex justify-between items-center">
                            <span class="font-semibold">List #{{ list.id }}</span>
                            <el-button 
                                type="danger" 
                                size="small" 
                                @click="deleteList(list.id)"
                                :icon="Delete"
                            >
                                Delete
                            </el-button>
                        </div>
                    </template>

                    <div class="space-y-3">
                        <div class="text-lg font-bold text-green-600">
                            Total: ${{ list.total.toFixed(2) }}
                        </div>
                        
                        <div v-if="list.products.length > 0">
                            <h4 class="font-medium mb-2">Products:</h4>
                            <div class="space-y-1">
                                <div 
                                    v-for="product in list.products" 
                                    :key="product.id"
                                    class="flex justify-between text-sm"
                                >
                                    <span>{{ product.name }} ({{ product.pivot.quantity }})</span>
                                    <span>${{ product.pivot.total.toFixed(2) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div v-else class="text-gray-500 text-sm">
                            No Products
                        </div>

                        <el-button 
                            type="primary" 
                            size="small" 
                            class="w-full"
                            @click="router.visit(`/shopping-lists/${list.id}`)"
                        >
                            View Details
                        </el-button>
                    </div>
                </el-card>
            </div>

            <div v-if="shoppingLists.length === 0" class="text-center py-12">
                <el-empty description="There are no shopping lists">
                    <el-button type="primary" @click="createList">
                        Create First Shopping List
                    </el-button>
                </el-empty>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router, usePage } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import { ElMessage } from 'element-plus';
import { Delete } from '@element-plus/icons-vue'


interface Product {
    id: number;
    name: string;
    price: number;
    pivot: {
        quantity: number;
        total: number;
    };
}

interface ShoppingList {
    id: number;
    total: number;
    created_at: string;
    products: Product[];
}

const props = defineProps<{
    shoppingLists: ShoppingList[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Shopping Lists',
        href: dashboard().url,
    },
];

const createList = () => {
    router.post('/shopping-lists');
};

const deleteList = (id: number) => {
    router.delete(`/shopping-lists/${id}`);
};

onMounted(() => {
    const page = usePage();
    if (page.props.flash?.success) {
        ElMessage.success(page.props.flash.success as string);
    }
});
</script>

<style scoped>
.shopping-list-card {
    transition: transform 0.2s;
}

.shopping-list-card:hover {
    transform: translateY(-2px);
}
</style>
