<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pertanyaan - #tanyarecgm</title>

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/questions.css') }}">
</head>

<body>

    <section class="questions-page">
        <div class="container">

            <!-- <div class="badge">
                <a href="https://docs.google.com/forms/d/e/1FAIpQLScuT-4mZVzwB8WclrX7lII9D-4zxnNMA5xSCUlDFvTiYSD8zg/viewform" class="btn-ask">
                    Ajukan Pertanyaan
                </a>
            </div> -->


            <h1 class="page-title">
                Daftar Pertanyaan Terjawab
            </h1>

            {{-- Search --}}
            <div class="search-wrapper">
                <form method="GET" action="{{ route('questions.index') }}" class="search-form">
                    <input
                        type="text"
                        id="searchInput"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari pertanyaan..."
                        class="search-input"
                        autocomplete="off">

                    <button type="submit" class="search-btn">
                        Cari
                    </button>
                </form>

                <div id="searchSuggestions" class="search-suggestions"></div>
            </div>

            {{-- Categories --}}
            <div class="categories-wrapper">
                <div class="categories">

                    <a href="{{ route('questions.index') }}"
                        class="category-chip {{ request('category') ? '' : 'active' }}">
                        Semua
                    </a>

                    @foreach($categories as $category)
                    <a href="{{ route('questions.index', [
                'category' => $category->id,
                'search' => request('search')
            ]) }}"
                        class="category-chip {{ request('category') == $category->id ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>
                    @endforeach

                </div>
            </div>

            {{-- Questions Grouped by Category --}}
            @forelse($groupedQuestions as $categoryName => $questions)

            <div class="category-section">

                <h2 class="category-title">
                    {{ $categoryName }}
                </h2>

                <div class="questions-list">

                    @foreach($questions as $question)

                    <a href="{{ route('questions.show', $question->id) }}"
                        class="question-card">

                        <div class="question-content">
                            <h3>{{ $question->judul }}</h3>

                            <span>
                                {{ \Carbon\Carbon::parse($question->date)->format('d M Y') }}
                            </span>
                        </div>

                        <div class="question-arrow">
                            →
                        </div>

                    </a>

                    @endforeach

                </div>

            </div>

            @empty

            <div class="empty-state">
                Pertanyaan tidak ditemukan. Coba lagi?
            </div>

            @endforelse

        </div>
    </section>

</body>

</html>
