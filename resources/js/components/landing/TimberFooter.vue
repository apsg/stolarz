<script setup lang="ts">
import { computed } from 'vue';
import { useWindowScroll } from '@vueuse/core';
import { ChevronUp } from 'lucide-vue-next';

const { y } = useWindowScroll();
const showScrollTop = computed(() => y.value > 500);

const exploreLinks = [
    { label: 'Home', href: '/' },
    { label: 'O nas', href: '/#about' },
    { label: 'Galeria', href: '/galeria/kuchnie' },
    { label: 'Kontakt', href: '/#contact' },
];

function scrollToTop(): void {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<template>
    <footer class="bg-timber-forest-dark py-16 text-white bg-wood">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-3">
                <!-- Left Column: Logo & Description -->
                <div>
                    <div class="mb-6 flex items-center gap-2">
                        <img src="/images/logo.svg" alt="Lumbert" class="h-12 w-auto">
                        <span class="font-timber text-xl font-bold uppercase tracking-wider">

                        </span>
                    </div>
                    <p class="mb-4 text-lg font-bold text-white">
                        DREWNIANE SCHODY I DRZWI
                    </p>
                    <p class="max-w-sm text-sm leading-relaxed text-white/70">
                    </p>
                </div>

                <!-- Middle Column: Explore Links -->
                <div>
                    <h3 class="font-timber mb-6 text-lg font-bold uppercase tracking-wider">

                    </h3>
                    <ul class="space-y-3">
                        <li v-for="link in exploreLinks" :key="link.label">
                            <a
                                :href="link.href"
                                class="uppercase text-sm text-white/70 transition-colors duration-200 hover:text-timber-orange"
                            >
                                {{ link.label }}
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Right Column: Contact Info -->
                <div>
                    <h3 class="font-timber mb-6 text-lg font-bold uppercase tracking-wider">
                        Informacje kontaktowe
                    </h3>
                    <div class="space-y-4 text-sm text-white/70">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-timber-terracotta mb-1">
                                STOLARNIA:
                            </p>
                            <p>Sportowa 24, 86-141 Lniano</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-timber-terracotta mb-1">
                                TELEFON:
                            </p>
                            <a
                                href="tel:+48664014532"
                                class="block transition-colors duration-200 hover:text-timber-orange"
                            >
                                664 014 532
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="mt-12 border-t border-white/10 pt-8 text-center">
                <p class="text-sm text-white/50">
                    &copy; 2026 Lumbert. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <Transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="translate-y-4 opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="translate-y-0 opacity-100"
        leave-to-class="translate-y-4 opacity-0"
    >
        <button
            v-if="showScrollTop"
            type="button"
            class="fixed bottom-8 right-8 z-50 flex h-12 w-12 items-center justify-center rounded-full bg-timber-orange shadow-lg transition-colors duration-200 hover:bg-timber-orange-hover"
            aria-label="Scroll to top"
            @click="scrollToTop"
        >
            <ChevronUp class="h-6 w-6 text-white" />
        </button>
    </Transition>
</template>
