<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $question->judul }} - #tanyarecgm</title>

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/question-detail.css') }}">
</head>

<body>

    <section class="question-detail-page">

        <div class="container">

            <a href="{{ route('questions.index') }}" class="back-btn">
                ← Kembali ke Daftar Pertanyaan
            </a>

            <article class="question-detail-card">

                <div class="question-meta">

                    <span class="category-badge">
                        {{ $category->name ?? 'Kategori Tidak Diketahui' }}
                    </span>

                    <span class="question-date">
                        {{ \Carbon\Carbon::parse($question->date)->format('d M Y') }}
                    </span>

                </div>

                <h1 class="question-title">
                    {{ $question->judul }}
                </h1>

                <div class="content-section">

                    <h2>Pertanyaan</h2>

                    <div class="content-box">
                        {!! nl2br(e($question->question)) !!}
                    </div>

                </div>

                <div class="content-section">

                    <h2>Jawaban</h2>

                    @if($question->link_vid)
                    <div class="video-container">
                        <iframe
                            src="{{ $question->link_vid }}"
                            title="Video Penjelasan"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    </div>
                    @endif

                    <div class="content-box answer-box">
                        {!! nl2br(e($question->answer)) !!}
                    </div>

                </div>


            </article>

        </div>

    </section>

</body>

</html>