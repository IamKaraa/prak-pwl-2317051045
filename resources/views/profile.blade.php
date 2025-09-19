<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PWL NIH BOSS</title>
    @vite('resources/css/profile.css')
</head>

<body>
    <main>
        <div class="box">
            <div class="bungkus">
                <div class="foto">
                    <img src="{{ asset('asset/pp.jpg') }}" alt="Profile" class="isifoto">
                </div>
                <div class="isi-main">
                    <div class="isi">{{ $nama }}</div>
                    <div class="isi">{{ $kelas }}</div>
                    <div class="isi">{{ $npm }}</div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>