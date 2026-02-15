<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    yandex_url: String,
});

const form = useForm({
    url: props.yandex_url || '',
});

const submit = () => {
    form.post(route('settings.store'), {
        onSuccess: () => {
            alert('Ссылка обновлена, база отзывов очищена. Теперь перейдите в Дашборд для загрузки данных.');
        },
    });
};
</script>

<template>
    <Head title="Settings" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Settings</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <InputLabel for="url" value="Ссылка на отзывы в Яндекс.Картах" />
                            <TextInput
                                id="url"
                                type="text"
                                class="mt-1 block w-full"
                                v-model="form.url"
                                required
                                autofocus
                                placeholder="https://yandex.ru/maps/org/..."
                            />
                            <p class="mt-2 text-sm text-gray-500">
                                После нажатия кнопки "Обновить", старые отзывы будут удалены, а страница Яндекса откроется в новом окне для синхронизации.
                            </p>
                            <InputError class="mt-2" :message="form.errors.url" />
                        </div>

                        <div class="flex items-center gap-4">
                            <PrimaryButton :disabled="form.processing">
                                {{ form.processing ? 'Сохранение...' : 'Обновить' }}
                            </PrimaryButton>
                            
                            <Transition enter-from-class="opacity-0" leave-to-class="opacity-0" class="transition ease-in-out">
                                <p v-if="form.recentlySuccessful" class="text-sm text-green-600 font-medium">
                                    Настройки сохранены, ожидайте загрузки...
                                </p>
                            </Transition>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>