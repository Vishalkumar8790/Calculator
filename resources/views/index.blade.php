<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Calculator') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container" style="max-width:900px;margin:40px auto;font-family:Arial,Helvetica,sans-serif;">
        <header style="text-align:center;margin-bottom:30px;">
            <h1>{{ config('app.name', 'Calculator') }}</h1>
            <p>Welcome to the home page.</p>
        </header>

        @if(!empty($tools) && count($tools))
            <section>
                <h2>Categories</h2>
                @foreach($tools as $category)
                    <article style="margin-bottom:18px;">
                        <h3>{{ $category->name ?? ($category->title ?? 'Category') }}</h3>
                        @if(!empty($category->tools) && count($category->tools))
                            <ul>
                                @foreach($category->tools as $tool)
                                    <li>{{ $tool->name ?? ($tool->title ?? $tool->slug) }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @endforeach
            </section>
        @else
            <p>No categories or tools found. Add categories/tools in the admin panel.</p>
        @endif

        <footer style="margin-top:40px;text-align:center;color:#666;">
            <small>&copy; {{ date('Y') }} {{ config('app.name', 'Calculator') }}</small>
        </footer>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
