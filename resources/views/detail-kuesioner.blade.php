@extends('components.layouts.master')

@section('content')
    <div class="flex-grow-1 mt-6">
        <section id="fakultas-detail">
            <div class="heading text-white position-relative d-flex flex-column justify-content-end py-4">
                <div class="position-relative z-1 container">
                    <h1 class="mb-0">{{ $form->judul }}</h1>
                </div>
                <img class="position-absolute z-0 pe-none object-fit-cover w-100 h-100"
                    src="https://picsum.photos/id/74/1000/800" alt="Fakultas">
            </div>
            <div class="container py-5">
                <h2 class="mb-4">Hi {{ auth()->user()->name }} 👋 . Isi Kuesioner ini Dengan Jujur</h2>
                <div class="row g-4">
                    <div class="col-lg-9 col-md-8 order-md-0 order-1">
                        <div class="vstack gap-4 mb-4">
                            <form action="{{ route('responses.store', $form->id) }}" method="POST">
                                @csrf

                                <div class="mb-3">
    <label class="form-label">Apa aktivitas kamu setelah lulus?</label>
    <select class="form-select" id="jenis_pertanyaan_selector">
        <option value="">-- Pilih --</option>
        <option value="Tidak kerja">Tidak kerja</option>
        <option value="Bekerja">Bekerja</option>
        <option value="Wiraswasta">Wiraswasta</option>
        <option value="Lanjut kuliah">Lanjut kuliah</option>
    </select>
</div>

                              @foreach ($form->questions as $question)
    @php
        $questionJenis = $question->jenis_pertanyaan;
        $isSemua = $questionJenis === 'Semua';
    @endphp

    <div class="mb-3 question-group"
         data-jenis="{{ $questionJenis }}"
         style="{{ $isSemua ? '' : 'display: none;' }}">

        <label class="form-label">{{ $question->question_text }}</label>

        @if ($question->question_type == 'text')
            <input type="text" name="answers[{{ $question->id }}]" class="form-control">
        @elseif ($question->question_type == 'date')
            <input type="date" name="answers[{{ $question->id }}]" class="form-control">
        @elseif ($question->question_type == 'radio')
            @foreach ($question->options as $option)
                <div class="form-check">
                    <input type="radio" name="answers[{{ $question->id }}]"
                           value="{{ $option['option'] }}" class="form-check-input">
                    <label class="form-check-label">{{ $option['option'] }}</label>
                </div>
            @endforeach
        @elseif ($question->question_type == 'checkbox')
            @foreach ($question->options as $option)
                <div class="form-check">
                    <input type="checkbox" name="answers[{{ $question->id }}][]"
                           value="{{ $option['option'] }}" class="form-check-input">
                    <label class="form-check-label">{{ $option['option'] }}</label>
                </div>
            @endforeach
        @endif
    </div>
@endforeach



                                <button type="submit" class="btn btn-primary">Kirim Jawaban</button>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selector = document.getElementById('jenis_pertanyaan_selector');
        const allQuestions = document.querySelectorAll('.question-group');

        function filterQuestions() {
            const selected = selector.value;

            allQuestions.forEach(q => {
                const jenis = q.getAttribute('data-jenis');

                // tampilkan pertanyaan dengan jenis 'Semua'
                if (jenis === 'Semua') {
                    q.style.display = 'block';
                }
                // tampilkan hanya jika sesuai pilihan user
                else if (jenis === selected) {
                    q.style.display = 'block';
                } else {
                    q.style.display = 'none';
                }
            });
        }

        selector.addEventListener('change', filterQuestions);
    });
</script>
@endpush
