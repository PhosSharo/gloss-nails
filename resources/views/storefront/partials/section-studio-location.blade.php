@php
    $chapterNumber = $chapterNumber ?? '05';
    $studioName = filled($settings->store_location_name)
        ? trim((string) $settings->store_location_name)
        : 'Glossnails Studio';
    $studioAddress = filled($settings->store_location_address)
        ? trim((string) $settings->store_location_address)
        : null;
    $studioHours = filled($settings->store_location_hours)
        ? trim((string) $settings->store_location_hours)
        : null;
    $mapEmbedUrl = $settings->storeLocationEmbedUrl();
    $mapExternalUrl = $settings->storeLocationExternalUrl();
@endphp

@if ((bool) $settings->store_location_enabled)
    <section id="lokasi-studio" class="studio-location scroll-mt-24" data-reveal="rule" aria-labelledby="lokasi-studio-judul">
        <div class="studio-location__inner">
            <div class="studio-location__card" data-reveal="split">
                <div class="studio-location__info">
                    <div>
                        <p class="studio-location__eyebrow">
                            Lokasi studio <span class="studio-location__chapter" aria-hidden="true">/ {{ $chapterNumber }}</span>
                        </p>
                        <h2 class="studio-location__headline" id="lokasi-studio-judul">{{ $studioName }}</h2>

                        @if ($studioAddress || $studioHours)
                            <dl class="studio-location__meta">
                                @if ($studioAddress)
                                    <div class="studio-location__meta-row">
                                        <dt>Alamat</dt>
                                        <dd>{{ $studioAddress }}</dd>
                                    </div>
                                @endif

                                @if ($studioHours)
                                    <div class="studio-location__meta-row">
                                        <dt>Jam Operasional</dt>
                                        <dd>{{ $studioHours }}</dd>
                                    </div>
                                @endif
                            </dl>
                        @endif

                        <p class="studio-location__note">
                            Tersedia ambil di tempat &amp; konsultasi ukuran dengan janji temu.
                        </p>
                    </div>

                    @if ($mapExternalUrl)
                        <div class="studio-location__actions">
                            <a
                                href="{{ $mapExternalUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="studio-location__cta"
                            >
                                <span>Buka di Google Maps</span>
                                <x-icons.arrow-up-right class="gn-icon--sm" width="14" height="14" />
                            </a>
                        </div>
                    @endif
                </div>

                <div class="studio-location__map">
                    @if ($mapEmbedUrl)
                        <iframe
                            src="{{ $mapEmbedUrl }}"
                            class="studio-location__iframe"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi {{ $studioName }}"
                            allowfullscreen
                        ></iframe>
                    @else
                        <div class="studio-location__map-empty">
                            <p>Peta studio belum dikonfigurasi.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
