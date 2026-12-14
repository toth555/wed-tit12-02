
@extends('layouts.app')

@section('title', 'การ์ดถึง ' . $to)

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #a8e6ff, #d6f5ff, #fff1f7);
        font-family: sans-serif;
    }

    .card-container {
        max-width: 600px;
        margin: 60px auto;
        padding: 20px;
        text-align: center;
    }

    .songkran-card {
        background: linear-gradient(145deg, #ffffff, #f0fbff);
        border: 5px solid #ffffff;
        border-radius: 25px;
        padding: 40px 30px;
        box-shadow: 0 12px 30px rgba(0, 130, 180, 0.2);
        position: relative;
    }

    .decoration {
        font-size: 40px;
        margin-bottom: 15px;
    }

    .songkran-card h1 {
        color: #008cba;
        font-size: 32px;
        margin-bottom: 25px;
    }

    .to-text {
        color: #e88baa;
        font-size: 22px;
        font-weight: bold;
    }

    .wish-box {
        background: #e8f8ff;
        border-radius: 18px;
        padding: 25px;
        margin: 25px 0;
        border-left: 5px solid #00b4db;
    }

    .wish-box p {
        color: #287d9b;
        font-size: 20px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .from-text {
        color: #008cba;
        font-size: 18px;
        margin-top: 25px;
    }

    .songkran-btn {
        display: inline-block;
        margin-top: 25px;
        padding: 13px 30px;
        background: linear-gradient(90deg, #00b4db, #0083b0);
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-weight: bold;
        transition: 0.3s;
    }

    .songkran-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0, 131, 176, 0.3);
    }

    .footer-text {
        color: #65a9bd;
        font-size: 14px;
        margin-top: 25px;
    }
</style>

<div class="card-container">

    <div class="songkran-card">

        <div class="decoration">
            🌺 💦 🌼
        </div>

        <h1>สุขสันต์วันสงกรานต์</h1>

        <p class="to-text">
            💌 ถึง {{ $to }}
        </p>

        <div class="wish-box">
            <p>{{ $wish }}</p>
        </div>

        <p class="from-text">
            ด้วยรักและปรารถนาดี ❤️
            <br>
            จาก {{ $from }}
        </p>

        <div class="decoration">
            🌸 🪷 🌸
        </div>

        <p class="footer-text">
            ขอให้มีความสุข สดชื่น และโชคดีตลอดปีใหม่ไทย
        </p>

    </div>

    <a href="{{ route('card.index') }}" class="songkran-btn">
        💦 สร้างการ์ดใหม่
    </a>

</div>

@endsection

