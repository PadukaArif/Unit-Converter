<section class="home-layout" aria-labelledby="home-title">
    <div class="home-intro">
        <h1 id="home-title" class="page-title">Pilih kategori</h1>
        <p class="page-subtitle">
            Konversi panjang, berat, atau suhu.
        </p>
    </div>

    <nav class="category-list" aria-label="Pilih kategori konversi">
        @foreach ($categories as $categoryKey => $categoryLabel)
            <a
                href="{{ route('converter.show', ['category' => $categoryKey]) }}"
                class="category-card"
            >
                <span class="category-index" aria-hidden="true">
                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                </span>

                <span class="category-card-title">{{ $categoryLabel }}</span>

                <span class="category-card-cta">
                    Buka <span aria-hidden="true">&rarr;</span>
                </span>
            </a>
        @endforeach
    </nav>
</section>