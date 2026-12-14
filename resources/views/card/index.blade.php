
@extends('layouts.app')

@section('title', 'สร้างการ์ดอวยพร')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #a8e6ff, #d6f5ff, #fff1f7);
        font-family: sans-serif;
    }

    .songkran-container {
        max-width: 550px;
        margin: 50px auto;
        padding: 35px;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 25px;
        box-shadow: 0 10px 30px rgba(0, 130, 180, 0.15);
        border: 3px solid #ffffff;
    }

    .songkran-container h1 {
        text-align: center;
        color: #008cba;
        font-size: 30px;
        margin-bottom: 10px;
    }

    .subtitle {
        text-align: center;
        color: #777;
        margin-bottom: 30px;
    }

    .flower {
        text-align: center;
        font-size: 40px;
        margin-bottom: 10px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #087da5;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .form-group input {
        width: 100%;
        padding: 13px;
        border: 2px solid #b9e9f8;
        border-radius: 12px;
        outline: none;
        box-sizing: border-box;
        font-size: 16px;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: #00a8d6;
        box-shadow: 0 0 8px rgba(0, 168, 214, 0.2);
    }

    .songkran-btn {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 15px;
        background: linear-gradient(90deg, #00b4db, #0083b0);
        color: white;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .songkran-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0, 131, 176, 0.3);
    }

    .footer-text {
        text-align: center;
        color: #65a9bd;
        margin-top: 20px;
        font-size: 14px;
    }
</style>

<div class="songkran-container">

    <div class="flower">🌺 💦 🌼</div>

    <h1>สุขสันต์วันสงกรานต์</h1>

    <p class="subtitle">
        สร้างการ์ดอวยพร ส่งความสุขให้คนพิเศษ 💙
    </p>

    <form action="{{ route('card.index') }}" method="GET">

        <div class="form-group">
            <label>💌 ส่งถึง</label>
            <input type="text" name="to"
                   placeholder="กรอกชื่อผู้รับ..." required>
        </div>

        <div class="form-group">
            <label>🌷 จาก</label>
            <input type="text" name="from"
                   placeholder="กรอกชื่อผู้ส่ง..." required>
        </div>

        <div class="form-group">
            <label>💖 คำอวยพร</label>
            <input type="text" name="wish"
                   placeholder="เขียนคำอวยพรดี ๆ ..." required>
        </div>

        <button type="submit" class="songkran-btn">
            💦 สร้างการ์ดอวยพร
        </button>

    </form>

    <p class="footer-text">
        🌸 ขอให้มีความสุข สุขภาพแข็งแรง ตลอดปีใหม่ไทย 🌸
    </p>

</div>

@endsection
