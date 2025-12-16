@extends('layouts.store')

@section('title', 'Liên Hệ Với Chúng Tôi')

@section('content')
<div class="product-detail-container" style="max-width: 600px; margin: 40px auto;">
    <h1>Liên Hệ</h1>
    <p>Chúng tôi luôn sẵn lòng lắng nghe ý kiến của bạn. Vui lòng điền vào biểu mẫu dưới đây:</p>

    <form action="#" method="POST" style="margin-top: 20px;">
        @csrf
        
        <div class="form-group">
            <label for="name">Tên của bạn:</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="message">Nội dung:</label>
            <textarea id="message" name="message" rows="5" required></textarea>
        </div>

        <button type="submit" class="btn">Gửi Liên Hệ</button>
    </form>
</div>
@endsection