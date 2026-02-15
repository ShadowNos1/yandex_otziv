<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    reviews: Object,
    stats: Object,
});

const isSyncing = ref(false);

const handleRefresh = () => {
    isSyncing.value = true;

    // Прямой POST запрос к вашему контроллеру, который теперь использует API ключ
    router.post(route('settings.sync'), {}, {
        preserveScroll: true,
        onFinish: () => {
            isSyncing.value = false;
        },
        onSuccess: () => {
            // Можно добавить системное уведомление, если в Laravel настроены flash-сообщения
        },
        onError: () => {
            alert('Ошибка при получении данных через API');
        }
    });
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('ru-RU', {
        day: '2-digit', month: '2-digit', year: 'numeric'
    });
};
</script>

<template>
    <Head title="Отзывы" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Управление отзывами</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                
                <div v-if="isSyncing" class="mb-6 bg-indigo-600 text-white p-4 rounded-lg shadow-lg animate-pulse flex items-center justify-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Синхронизация с Яндекс.Картами...</span>
                </div>

                <div class="flex flex-col md:flex-row gap-6">
                    <div class="w-full md:w-2/3 space-y-4">
                        <div v-if="reviews.data.length === 0" class="bg-white p-10 rounded-lg shadow text-center text-gray-400 italic">
                            Отзывов пока нет. Нажмите «Обновить данные», чтобы подтянуть их через API.
                        </div>

                        <div v-for="review in reviews.data" :key="review.id" 
                             class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500 transition hover:shadow-md">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h3 class="font-bold text-gray-900">{{ review.author_name }}</h3>
                                    <div class="flex text-yellow-400 mt-1">
                                        <span v-for="i in 5" :key="i">
                                            <svg class="w-4 h-4 fill-current" :class="i <= review.rating ? '' : 'text-gray-300'" viewBox="0 0 20 20">
                                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                                <span class="text-xs text-gray-400 font-mono">{{ formatDate(review.published_at) }}</span>
                            </div>
                            <p class="text-gray-700 text-sm leading-relaxed">{{ review.text }}</p>
                        </div>
                    </div>

                    <div class="w-full md:w-1/3">
                        <div class="bg-white shadow-sm sm:rounded-lg p-8 text-center sticky top-6">
                            <h3 class="text-gray-400 text-xs uppercase font-bold tracking-widest">Рейтинг заведения</h3>
                            <div class="text-6xl font-black text-gray-800 my-4">
                                {{ stats.average }}<span class="text-2xl text-gray-300">/5</span>
                            </div>
                            
                            <div class="flex justify-center text-yellow-400 mb-6">
                                <svg v-for="i in 5" :key="i" class="w-6 h-6 fill-current" viewBox="0 0 20 20">
                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                </svg>
                            </div>

                            <div class="border-t border-gray-100 pt-6 mb-8">
                                <p class="text-sm text-gray-500">Всего обработано отзывов</p>
                                <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                            </div>

                            <button @click="handleRefresh" :disabled="isSyncing"
                                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl transition shadow-lg active:scale-95 disabled:opacity-50 flex items-center justify-center">
                                <span v-if="isSyncing">Обновление...</span>
                                <span v-else>Обновить данные</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>