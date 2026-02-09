<template>
    <div class="min-h-screen grid lg:grid-cols-2 bg-brand-navy overflow-hidden">
        <div class="flex items-center justify-center p-8 z-10">
            <div
                class="w-full max-w-md space-y-8 glass-card p-10 rounded-3xl animate-fade-in-up"
            >
                <div class="text-center">
                    <img
                        :src="'/images/logo.png'"
                        alt="CodePulse"
                        class="h-16 mx-auto mb-6 hover:scale-105 transition-transform"
                    />
                    <h2 class="text-3xl font-bold tracking-tight text-white">
                        Welcome Back
                    </h2>
                    <p class="text-slate-400 mt-2">
                        Enter your credentials to access the heartbeat of
                        Africa.
                    </p>
                </div>

                <form @submit.prevent="handleLogin" class="mt-8 space-y-6">
                    <div class="space-y-4">
                        <div>
                            <label
                                class="text-sm font-medium text-slate-300 ml-1"
                                >Email Address</label
                            >
                            <input
                                v-model="form.email"
                                type="email"
                                required
                                placeholder="name@codepulse.africa"
                                class="w-full mt-1 px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:ring-2 focus:ring-brand-red focus:border-transparent outline-none transition-all text-white"
                            />
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-slate-300 ml-1"
                                >Password</label
                            >
                            <div class="relative">
                                <input
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    required
                                    placeholder="••••••••"
                                    class="w-full mt-1 px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:ring-2 focus:ring-brand-red focus:border-transparent outline-none transition-all text-white"
                                />
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition-colors"
                                >
                                    <i
                                        :class="[
                                            'fas',
                                            showPassword
                                                ? 'fa-eye-slash'
                                                : 'fa-eye',
                                        ]"
                                    ></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label
                            class="flex items-center text-slate-400 cursor-pointer group"
                        >
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="hidden"
                            />
                            <div
                                class="w-5 h-5 border-2 border-white/10 rounded flex items-center justify-center mr-2 group-hover:border-brand-red transition-colors"
                                :class="{
                                    'bg-brand-red border-brand-red':
                                        form.remember,
                                }"
                            >
                                <i
                                    v-if="form.remember"
                                    class="fas fa-check text-[10px] text-white"
                                ></i>
                            </div>
                            Remember me
                        </label>
                        <router-link
                            to="/forgot-password"
                            class="text-brand-red hover:text-red-400 transition-colors font-semibold"
                            >Forgot Password?</router-link
                        >
                    </div>

                    <button
                        :disabled="loading"
                        type="submit"
                        class="btn-pulse w-full py-4 rounded-xl font-bold text-white flex items-center justify-center gap-2 group"
                    >
                        <svg
                            v-if="loading"
                            class="animate-spin h-5 w-5 text-white"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4"
                            ></circle>
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                            ></path>
                        </svg>
                        <span>{{
                            loading
                                ? "Securing Session..."
                                : "Sign In to Dashboard"
                        }}</span>
                        <i
                            v-if="!loading"
                            class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"
                        ></i>
                    </button>

                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-white/10"></div>
                        </div>
                        <div
                            class="relative flex justify-center text-xs uppercase"
                        >
                            <span class="bg-[#06162d] px-2 text-slate-500"
                                >Or pulse with social</span
                            >
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="relative my-8">
                            <div class="absolute inset-0 flex items-center">
                                <div
                                    class="w-full border-t border-white/10"
                                ></div>
                            </div>
                            <div
                                class="relative flex justify-center text-xs uppercase"
                            >
                                <span
                                    class="bg-[#06162d] px-3 text-slate-500 font-semibold tracking-widest"
                                    >Rapid Access</span
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" class="btn-social group">
                                <i
                                    class="fab fa-google text-red-500 group-hover:scale-110 transition-transform"
                                ></i>
                                <span class="text-sm">Google</span>
                            </button>

                            <button type="button" class="btn-social group">
                                <i
                                    class="fab fa-x-twitter text-white group-hover:scale-110 transition-transform"
                                ></i>
                                <span class="text-sm">X.com</span>
                            </button>

                            <button type="button" class="btn-social group">
                                <i
                                    class="fab fa-facebook text-blue-500 group-hover:scale-110 transition-transform"
                                ></i>
                                <span class="text-sm">Facebook</span>
                            </button>

                            <button type="button" class="btn-social group">
                                <i
                                    class="fab fa-linkedin text-blue-400 group-hover:scale-110 transition-transform"
                                ></i>
                                <span class="text-sm">LinkedIn</span>
                            </button>
                        </div>
                    </div>

                    <p class="text-center text-slate-400 text-sm mt-6">
                        New to the beat?
                        <router-link
                            to="/register"
                            class="text-white font-bold hover:text-brand-red transition-colors"
                            >Join the Pulse</router-link
                        >
                    </p>
                </form>
            </div>
        </div>

        <div
            class="hidden lg:flex relative items-center justify-center bg-gradient-to-br from-brand-navy to-black overflow-hidden"
        >
            <div
                class="absolute inset-0 flex items-center justify-center opacity-20"
            >
                <div
                    class="w-[500px] h-[500px] bg-brand-red rounded-full filter blur-[120px] animate-pulse"
                ></div>
            </div>
            <svg
                class="w-3/4 h-auto animate-float z-20"
                viewBox="0 0 500 500"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M100 250H150L180 150L220 350L250 250H300"
                    stroke="#e31b23"
                    stroke-width="8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="heartbeat-path"
                />
                <circle
                    cx="250"
                    cy="250"
                    r="200"
                    stroke="white"
                    stroke-width="2"
                    stroke-dasharray="10 10"
                    class="opacity-20"
                />
            </svg>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from "vue";
import { useAuthStore } from '@/stores/auth';
import { useRouter } from "vue-router";

const auth = useAuthStore();
const router = useRouter();
const loading = ref(false);
const showPassword = ref(false);

const form = reactive({
    email: "",
    password: "",
    remember: false,
});

const handleLogin = async () => {
    loading.value = true;
    try {
        await auth.login(form);
        window.toast("Pulse synchronization complete. Welcome.", "success");
        router.push("/dashboard");
    } catch (error) {
        window.toast(
            error.response?.data?.message || "Verification failed",
            "error",
        );
    } finally {
        loading.value = false;
    }
};
</script>

<style scoped>
.heartbeat-path {
    stroke-dasharray: 1000;
    stroke-dashoffset: 1000;
    animation: draw 3s ease-in-out infinite;
}
@keyframes draw {
    to {
        stroke-dashoffset: 0;
    }
}
@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-fade-in-up {
    animation: fade-in-up 0.8s ease-out forwards;
}
</style>
