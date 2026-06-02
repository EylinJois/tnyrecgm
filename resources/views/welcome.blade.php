<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>#tanyarecgm</title>

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

    <section class="hero">
        <div class="container">

            <div class="badge">
                Direktori Tanya REC GM
            </div>

            <h1 class="hero-title">
                Welcome to
                <span>#tanyarecgm</span>
            </h1>

            <p class="hero-description">
                Platform untuk bertanya dan melihat berbagai
                pertanyaan yang telah dijawab oleh REC GM.
            </p>

            <div class="button-group">
                <a href="https://docs.google.com/forms/d/e/1FAIpQLScuT-4mZVzwB8WclrX7lII9D-4zxnNMA5xSCUlDFvTiYSD8zg/viewform" class="btn btn-primary">
                    Ajukan Pertanyaan
                </a>

                <a href="{{ route('questions.index') }}" class="btn btn-secondary">
                    Daftar Pertanyaan Terjawab
                </a>
            </div>

        </div>
    </section>

</body>
</html>