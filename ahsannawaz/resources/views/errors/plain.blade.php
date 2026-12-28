{{-- For moments when little may work: no database, no other files. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>{{ $title }} | Ahsan Nawaz</title>
    <style>
        body { display: grid; min-height: 100vh; margin: 0; place-items: center; font: 17px/1.6 system-ui, sans-serif; color: #2b1a16; background: linear-gradient(180deg, #fdf4ea, #fbe6d2); }
        main { box-sizing: border-box; width: min(34rem, 100% - 2rem); padding: 2.6rem 1.8rem; border: 1px solid #e6bf8c; border-radius: 1.4rem; text-align: center; background: #fffdf9; box-shadow: 0 6px 0 #d9a765, 0 24px 40px -20px rgba(120, 65, 25, .5); }
        h1 { margin: 0; font: 500 2.1rem/1.2 Georgia, serif; color: #8b1a3b; } p { margin: .9rem 0 1.6rem; }
        a { display: inline-block; padding: .8rem 1.7rem; border-radius: 9rem; font-weight: 600; text-decoration: none; color: #fff3e4; background: #7a1034; } a:focus-visible { outline: 3px solid #b8812f; outline-offset: 3px; }
    </style>
</head>
<body><main><h1>{{ $title }}</h1><p>{{ $text }}</p><a href="/">Back to Home</a></main></body>
</html>
