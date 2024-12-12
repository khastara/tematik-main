<x-mail::message>
    <div class="content text-center">
        <p class="p-med text-center mb-30"style="font-size: 14px;">
           Anda diundang menjadi user di organisasi
        </p>
        <strong class="fw-700 d-block mb-30" style="font-size: 24px;color: #2F59BF;">{{ $details['title'] }}</strong>
        <p class="p-med text-center mb-30"style="font-size: 14px;">
           Password anda
        </p>
        <strong class="fw-700 d-block mb-30" style="font-size: 24px;color: #2F59BF;">{{ $details['password'] }}</strong>
        <p class="p-med text-center mb-20">
        Mohon jangan bagikan password ini kesiapa pun.
        </p>
    </div>
</x-mail::message>
