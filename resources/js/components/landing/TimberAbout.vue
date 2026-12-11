<script setup lang="ts">
import { useScrollReveal } from '@/composables/useScrollReveal';

const { scrollRef } = useScrollReveal();
</script>

<template>
    <section
        id="about"
        :ref="scrollRef"
        class="scroll-reveal bg-rings bg-white py-24"
    >
        <div
            class="mx-auto mb-3 max-w-7xl bg-orange-600 px-4 text-white sm:px-6 lg:px-8"
            style="padding: 10px 30px; font-size: 20px"
        >
            <div class="px-4">
                <a
                    href="https://stolarzpj.pl/Regulamin_Konkursu_Stolarnia.pdf"
                    target="_blank"
                >
                    Regulamin konkursu „10 LAT NASZEJ STOLARNI”
                </a>
            </div>
        </div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-16 lg:grid-cols-2">
                <div class="relative">
                    <div class="overflow-hidden rounded-xl">
                        <img
                            src="/images/about_img_01.jpg"
                            alt="Master craftsman at work"
                            class="h-[500px] w-full object-cover"
                        />
                    </div>
                </div>

                <div>
                    <p
                        class="mb-3 text-sm font-semibold tracking-wider text-timber-terracotta uppercase"
                    >
                        O NASZEJ FIRMIE
                    </p>
                    <h2
                        class="mb-6 font-timber text-3xl font-bold text-timber-charcoal uppercase lg:text-4xl"
                    >
                        PRACOWNIA STOLARSKA Z WIELOLETNIM DOŚWIADCZENIEM
                    </h2>
                    <p class="mb-1 leading-relaxed text-timber-charcoal/70">
                        Wszystko zaczęło się w 1965 roku od pasji jednego
                        człowieka – naszego taty, Henryka Jędrzejewskiego. To
                        właśnie wtedy zdał on egzamin czeladniczy i oficjalnie
                        został stolarzem. Przez lata zdobywał cenne
                        doświadczenie w fabryce mebli w Maksymilianowie, by w
                        1982 roku podjąć odważną decyzję o otwarciu własnego
                        zakładu. Miłość do drewna okazała się zaraźliwa – w 1989
                        roku egzamin zdał również mój brat Wojciech własną
                        działalność stolarską założył w roku 2000.
                    </p>
                    <p class="mb-1 leading-relaxed text-timber-charcoal/70">
                        A ja? W młodości powtarzałem, że na pewno nie zostanę
                        stolarzem. Życie napisało jednak własny scenariusz i w
                        2002roku zdalem również egzaminy czeladnicze a w 2016
                        roku powołałem do życia firmę Schody i
                        drzwi Jędrzejewski. Przez te wszystkie dekady nasze drogi
                        nieustannie się przeplatały – współpracowaliśmy,
                        wspieraliśmy się i niejednokrotnie ramię w ramię
                        realizowaliśmy wspólne projekty. W 2007 roku brat wpadł
                        na pomysł, by zagospodarować powstające u nas trociny i
                        rozpoczął produkcję pelletu. Biznes ten rozwinął się na
                        tyle dynamicznie, że w 2020 roku postawił nowoczesną
                        halę i w pełni poświęcił się tej branży.
                    </p>
                    <p class="mb-8 leading-relaxed text-timber-charcoal/70">
                        My pozostaliśmy w miejscu, w którym wszystko się
                        zaczęło. Z szacunkiem do rodzinnej tradycji i
                        rzemieślniczego kunsztu, ale z głową pełną nowych
                        pomysłów – nieustannie modernizujemy nasz zakład, by
                        łączyć wielopokoleniowe doświadczenie z najnowszymi
                        trendami w stolarstwie.
                    </p>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="overflow-hidden rounded-xl">
                            <img
                                src="/images/about_img_02.jpg"
                                alt="Wood workshop"
                                class="h-40 w-full object-cover"
                            />
                        </div>
                        <div
                            class="absolute -right-6 bottom-8 flex h-40 w-40 items-center justify-center rounded-full bg-timber-gold p-3 text-center shadow-lg"
                        >
                            <div
                                class="flex flex-col items-center justify-center"
                            >
                                <span
                                    class="text-3xl leading-none font-extrabold text-white"
                                    >40</span
                                >
                                <span
                                    class="text-xs leading-tight font-bold text-white uppercase"
                                    >LAT TRADYCJI</span
                                >
                            </div>
                        </div>
                        <div class="overflow-hidden rounded-xl">
                            <img
                                src="/images/about_img_03.jpg"
                                alt="Handcrafted wood detail"
                                class="h-40 w-full object-cover"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
