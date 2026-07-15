@extends('sideadmin')

@section('title','Dashboard Admin')
@section('header','Dashboard Admin')

@section('konten')




<style>

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(20px);
}

to{
opacity:1;
transform:translateY(0);
}
}

@keyframes fadeRight{
from{
opacity:0;
transform:translateX(40px);
}

to{
opacity:1;
transform:translateX(0);
}
}

.animate-fade-up{
animation:fadeUp .7s ease forwards;
}

.animate-right{
animation:fadeRight .8s ease forwards;
}

</style>


<div class="space-y-8">

    <!-- HEADER -->
    <div
        class="opacity-0 animate-fade-up"
        style="animation-fill-mode:forwards;">

        <h1
            class="
            text-3xl
            font-bold
            text-slate-800">

            Selamat Datang,
            {{ Auth::user()->nama }}

        </h1>

        <p
            class="
            text-slate-500
            mt-2">

            Ringkasan monitoring
            pengelolaan sampah
            E-Trash Pokmas Griya Asieg

        </p>

    </div>


    <!-- GRAFIK -->
    <div
        class="
        grid
        grid-cols-1
        xl:grid-cols-2
        gap-6">

        <!-- GRAFIK BULAN INI -->
        <div
            class="
            bg-white
            rounded-3xl
            shadow-lg
            p-6
            opacity-0
            animate-fade-up"

            style="
            animation-delay:200ms;
            animation-fill-mode:forwards;">

            <div
                class="
                flex
                items-center
                justify-between">

                <div>

                    <h2
                        class="
                        text-xl
                        font-bold
                        text-slate-800">

                        Grafik Sampah Bulan Ini

                    </h2>

                    <p
                        class="
                        text-sm
                        text-slate-500
                        mt-1">

                        Total berat sampah per hari

                    </p>

                </div>

                <div
                    class="
                    w-14
                    h-14
                    rounded-2xl
                    bg-green-100
                    flex
                    items-center
                    justify-center">

                    <i
                        class="
                        fas
                        fa-chart-line
                        text-green-600
                        text-xl"></i>

                </div>

            </div>

            <div class="mt-8">

                <canvas
                    id="grafikSampah"
                    height="110">
                </canvas>

            </div>

        </div>



        <!-- PERBANDINGAN -->
        <div
            class="
            bg-white
            rounded-3xl
            shadow-lg
            p-6
            opacity-0
            animate-fade-up"

            style="
            animation-delay:350ms;
            animation-fill-mode:forwards;">

            <div
                class="
                flex
                items-center
                justify-between">

                <div>

                    <h2
                        class="
                        text-xl
                        font-bold
                        text-slate-800">

                        Perbandingan Sampah

                    </h2>

                    <p
                        class="
                        text-sm
                        text-slate-500
                        mt-1">

                        Bulan ini vs bulan sebelumnya

                    </p>

                </div>

                <div
                    class="
                    w-14
                    h-14
                    rounded-2xl
                    bg-emerald-100
                    flex
                    items-center
                    justify-center">

                    <i
                        class="
                        fas
                        fa-chart-column
                        text-emerald-600
                        text-xl"></i>

                </div>

            </div>


            <div class="mt-8">

                <canvas
                    id="grafikPerbandingan"
                    height="110">
                </canvas>

            </div>

        </div>

    </div>



    <!-- BANNER -->
    <div
        class="
        relative
        overflow-hidden
        rounded-3xl
        p-8
        text-white
        shadow-xl
        bg-gradient-to-r
        from-green-700
        via-green-600
        to-emerald-600
        opacity-0
        animate-right"

        style="
        animation-delay:500ms;
        animation-fill-mode:forwards;">

        <div
            class="
            absolute
            right-0
            top-0
            opacity-10">

            <i
                class="
                fas
                fa-recycle
                text-[220px]">
            </i>

        </div>


        <div class="relative z-10">

            <h2
                class="
                text-3xl
                font-bold">

                Dashboard Monitoring E-Trash

            </h2>

            <p
                class="
                mt-3
                text-green-100
                max-w-3xl">

                Pantau perkembangan
                pengelolaan sampah
                dan bandingkan
                performa pengumpulan
                antar bulan.

            </p>


            <div
                class="
                mt-8
                grid
                grid-cols-2
                md:grid-cols-4
                gap-4">

                <div
                    class="
                    bg-white/20
                    rounded-xl
                    p-4
                    backdrop-blur">

                    <div class="text-sm">
                        Bulan Lalu
                    </div>

                    <div
                        class="
                        text-2xl
                        font-bold">

                        {{ number_format($bulanLalu) }}
                        Kg

                    </div>

                </div>


                <div
                    class="
                    bg-white/20
                    rounded-xl
                    p-4
                    backdrop-blur">

                    <div class="text-sm">
                        Bulan Ini
                    </div>

                    <div
                        class="
                        text-2xl
                        font-bold">

                        {{ number_format($bulanIni) }}
                        Kg

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



<script>

new Chart(
document.getElementById(
'grafikSampah'
),
{
type:'line',

data:{
labels:@json($hari),

datasets:[{

label:'Kg Sampah',

data:
@json(
$dataBulanIni
),

fill:true,

tension:.4,

borderWidth:3,

borderColor:
'#16a34a',

backgroundColor:
'rgba(34,197,94,.12)',

pointRadius:4

}]
},

options:{
responsive:true,

plugins:{
legend:{
display:true
}
}
}
}
);



new Chart(
document.getElementById(
'grafikPerbandingan'
),
{
type:'bar',

data:{

labels:[
'Bulan Lalu',
'Bulan Ini'
],

datasets:[{

label:
'Total Sampah (Kg)',

data:[
{{ $bulanLalu }},
{{ $bulanIni }}
],

backgroundColor:[
'#f59e0b',
'#16a34a'
],

borderRadius:12

}]
},

options:{
responsive:true,

plugins:{
legend:{
display:false
}
}
}
}
);

</script>

@endsection