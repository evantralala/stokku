{{--
    Pertanyaan "Maksudnya …?" di pratinjau impor. $tebakan: kunci, label, asli, saran, ada, baris (tempat munculnya).
--}}
@if ($tebakan !== [])
    <section class="impor-tebakan" aria-labelledby="judul-tebakan">
        <div class="impor-tebakan-kepala">
            <h2 id="judul-tebakan">{{ __('Perlu Dicek (:n)', ['n' => count($tebakan)]) }}</h2>
            @if (count($tebakan) > 1)
                <button type="button" class="btn btn-sm" data-terima-semua hidden>{{ __('Ya untuk Semua') }}</button>
            @endif
        </div>
        <p class="satuan">{{ __('Ada tulisan yang mirip nama di sistem. Pilih Ya bila maksudnya sama. Baris yang belum dijawab tidak disimpan.') }}</p>

        @foreach ($tebakan as $t)
            <fieldset class="tebakan" data-tebakan="{{ $t['kunci'] }}">
                <legend class="tebakan-tanya">
                    {{ __($t['label']) }} <q>{{ $t['asli'] }}</q>,
                    @if ($t['ada'])
                        {!! __('mirip <strong>:saran</strong> yang sudah ada. Maksudnya itu?', ['saran' => e($t['saran'])]) !!}
                    @else
                        {!! __('maksudnya <strong>:saran</strong>?', ['saran' => e($t['saran'])]) !!}
                    @endif
                </legend>
                <span class="satuan num">{{ $awalanBaris ?? __('Baris').' ' }}{{ implode(', ', $t['baris']) }}</span>
                <div class="tebakan-pilih">
                    <label class="tebakan-opsi">
                        <input type="radio" name="tebakan[{{ $t['kunci'] }}]" value="{{ \App\Services\Impor\PembersihImpor::TERIMA }}">
                        <span>{{ __('Ya, :saran', ['saran' => $t['saran']]) }}</span>
                    </label>
                    <label class="tebakan-opsi">
                        <input type="radio" name="tebakan[{{ $t['kunci'] }}]" value="{{ \App\Services\Impor\PembersihImpor::TOLAK }}">
                        <span>{{ $t['ada'] ? __('Bukan, data baru') : 'Bukan' }}</span>
                    </label>
                </div>
            </fieldset>
        @endforeach
    </section>
@endif
