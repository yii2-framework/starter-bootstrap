<script setup>
import { Head, useForm } from "@inertiajs/vue3";

const props = defineProps({
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({ token: props.token });

const submit = () => {
    form.post(`/user/confirm-email?token=${encodeURIComponent(props.token)}`, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Confirm your email" />

    <div class="grow flex items-center justify-center py-8">
        <div
            class="overflow-hidden rounded-2xl shadow-lg dark:shadow-gray-900/50 bg-gray-50 dark:bg-gray-800 w-full max-w-[900px]"
        >
            <div class="flex flex-col md:flex-row">
                <!-- Brand panel -->
                <div
                    class="hidden md:flex md:w-5/12 login-brand-panel text-white"
                >
                    <div
                        class="flex flex-col justify-between p-6 lg:p-8 w-full"
                    >
                        <div>
                            <img
                                src="/images/yii3_full_white_for_dark.svg"
                                alt="Yii Framework"
                                class="mb-6"
                                height="40"
                            />
                        </div>
                        <div>
                            <h2
                                class="font-display font-bold mb-3 text-[1.75rem] leading-tight"
                            >
                                Almost<br />There.
                            </h2>
                            <p class="opacity-75 text-[0.9rem]">
                                One click to confirm your email address and gain
                                full access to your account.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Form panel -->
                <div class="w-full md:w-7/12">
                    <div class="p-6 lg:p-8">
                        <div class="text-center mb-6">
                            <div class="md:hidden mb-4">
                                <img
                                    src="/images/yii3_full_black_for_light.svg"
                                    alt="Yii Framework"
                                    class="dark:invert mx-auto"
                                    height="36"
                                />
                            </div>
                            <h1
                                class="text-2xl font-bold mb-1 text-gray-900 dark:text-white"
                            >
                                Confirm your email
                            </h1>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Click the button below to verify your email
                                address
                            </p>
                        </div>

                        <form @submit.prevent="submit">
                            <div
                                class="flex items-start gap-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-100 dark:bg-gray-700/50 px-4 py-3 text-sm text-gray-600 dark:text-gray-300 mb-5"
                            >
                                <span class="mt-0.5 shrink-0" aria-hidden="true"
                                    >&#10003;</span
                                >
                                <span>
                                    Your verification token has been validated.
                                    Press the button to complete the process.
                                </span>
                            </div>

                            <input type="hidden" name="token" :value="token" />

                            <button
                                type="submit"
                                class="w-full login-btn text-white py-3 rounded-lg text-lg font-semibold cursor-pointer"
                                :disabled="form.processing"
                            >
                                Confirm email address
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
