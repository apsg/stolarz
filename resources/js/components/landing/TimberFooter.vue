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
    <footer class="bg-wood bg-timber-forest-dark py-16 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-3">
                <!-- Left Column: Logo & Description -->
                <div>
                    <div class="mb-6 flex items-center gap-2">
                        <img
                            src="/images/logo.svg"
                            alt="Lumbert"
                            class="h-12 w-auto"
                        />
                        <span
                            class="font-timber text-xl font-bold tracking-wider uppercase"
                        >
                        </span>
                    </div>
                    <p class="mb-4 text-lg font-bold text-white">
                        DREWNIANE SCHODY I DRZWI
                    </p>
                    <p
                        class="max-w-sm text-sm leading-relaxed text-white/70"
                    ></p>
                </div>

                <!-- Middle Column: Explore Links -->
                <div>
                    <h3
                        class="mb-6 font-timber text-lg font-bold tracking-wider uppercase"
                    ></h3>
                    <ul class="space-y-3">
                        <li v-for="link in exploreLinks" :key="link.label">
                            <a
                                :href="link.href"
                                class="text-sm text-white/70 uppercase transition-colors duration-200 hover:text-timber-orange"
                            >
                                {{ link.label }}
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Right Column: Contact Info -->
                <div>
                    <h3
                        class="mb-6 font-timber text-lg font-bold tracking-wider uppercase"
                    >
                        Informacje kontaktowe
                    </h3>
                    <div class="space-y-4 text-sm text-white/70">
                        <div>
                            <p
                                class="mb-1 text-xs font-bold tracking-wider text-timber-terracotta uppercase"
                            >
                                STOLARNIA:
                            </p>
                            <p>
                                <a
                                    href="https://www.google.com/maps/place/Schody+i+Drzwi+Piotr+Jędrzejewski/@53.5254407,18.217244,518m/data=!3m1!1e3!4m6!3m5!1s0x4702e5796f6b360b:0x27be64d4550ea8c9!8m2!3d53.5254408!4d18.2208134!16s%2Fg%2F11yztt1pk0?entry=ttu&g_ep=EgoyMDI2MTIwNy4wIKXMDSoASAFQAw%3D%3D"
                                    target="_blank"
                                    >Sportowa 24, 86-141 Lniano</a
                                >
                            </p>
                        </div>
                        <div>
                            <p
                                class="mb-1 text-xs font-bold tracking-wider text-timber-terracotta uppercase"
                            >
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
            class="fixed right-8 bottom-8 z-50 flex h-12 w-12 items-center justify-center rounded-full bg-timber-orange shadow-lg transition-colors duration-200 hover:bg-timber-orange-hover"
            aria-label="Scroll to top"
            @click="scrollToTop"
        >
            <ChevronUp class="h-6 w-6 text-white" />
        </button>
    </Transition>
</template>
