@if ($errors->any())
    <div class="alert alert-danger">
        <strong>錯誤！</strong> 請修正以下問題：
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif