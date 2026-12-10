<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="ギリシャへ旅行に行った時の思い出">
        <meta name="keywords" content="ギリシャ,Greece,アテネ,メテオラ,サントリーニ,ロドス,エーゲ海">
        <title>ギリシャ旅行</title>

        <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Lato:400" rel="stylesheet" type="text/css">
        <link href="https://fonts.googleapis.com/css?family=Raleway:100,600" rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

        <!-- css -->
        <link href="{{url('/css/top_style.css')}}" rel="stylesheet">
        <link href="{{url('/css/pagetop.css')}}" rel="stylesheet">

    </head>

    <body>

        <header>
        </header>

        <main>
            <div id="top">
                <div class="jumbotron" style="background-color: #00AFEC;">
                    <div class="container">
                        <h1>Memories of the </br> trip to Greece</h1>
                        <cite title="Source Title">Trip Date　　2017.7.10 - 7.17</cite>
                    </div>
                </div>
            </div>

        </main>

        <div class="jumbotron" style="background-color: #ffffff">
            <div class="container" style="margin-bottom: 20%;">
                <h1 class="text-center" style="margin-top: 20%;margin-bottom: 20%;">Athens</h1>
                <div class="row">
                    <a href="{{url('/athens')}}">
                    <div class="col-md-6"><img src="{{url('/img/P1018182.jpg')}}" class="img-responsive " /></div>
                    </a>
                    <div class="col-md-6">
                        <p>ギリシャの首都。パルテノン神殿が見えます。</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="jumbotron" style="background-color: #187FC4;color: #FFFFFF;">
            <div class="container" style="margin-bottom: 20%;">
                <h1 class="text-center" style="margin-top: 20%;margin-bottom: 20%;">Santorini</h1>
                <div class="row">
                    <div class="col-md-6">
                        <p>白と青のコントラストのキレイな街並み<br/>眼下に広がるエーゲ海</p>
                    </div>
                    <a href="{{url('/santorini')}}">
                    <div class="col-md-6"><img src="{{url('/img/P1019442.jpg')}}" class="img-responsive " /></div>
                    </a>
                </div>
            </div>
        </div>

        <div class="jumbotron" style="background-color: #ffffff">
            <div class="container" style="margin-bottom: 20%;">
                <h1 class="text-center" style="margin-top: 20%;margin-bottom: 20%;">Meteora</h1>
                <div class="row">
                    <a href="{{url('/meteora')}}">
                    <div class="col-md-6"><img src="{{url('/img/P1018352.jpg')}}" class="img-responsive " /></div>
                    </a>
                    <div class="col-md-6">
                        <p>切り立った岩<br/>岩の上の修道院<br/>天空の城ラピュタのような世界観</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="jumbotron" style="background-color: #00ADA9;color: #FFFFFF;">
            <div class="container" style="margin-bottom: 20%;">
                <h1 class="text-center" style="margin-top: 20%;margin-bottom: 20%;">Rodos</h1>
                <div class="row">
                    <div class="col-md-6">
                        <p>中世の街並み<br>ロマンシングサガのような世界観</p>
                    </div>
                    <div class="col-md-6"><img src="{{url('/img/P1019131.jpg')}}" class="img-responsive " /></div>
                    </a>
                </div>

            </div>
        </div>

        <footer>
            @include("footer")
        </footer>
        @include("script")
    </body>
</html>
