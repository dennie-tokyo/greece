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
        <link href="https://fonts.googleapis.com/earlyaccess/kokoro.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

        <!-- css -->
        <link href="{{url('/css/detail.css')}}" rel="stylesheet">
        <link href="{{url('/css/lity.min.css')}}" rel="stylesheet">
        <link href="{{url('/css/pagetop.css')}}" rel="stylesheet">

    </head>

    <body>

        <header>
        </header>

        <main>

            @include($contents)
            <div class="container">
                <h2 style="margin-top: 10%;margin-bottom: 5%;">Other Contents</h2>
                <div class="row">
                    @foreach ($collection as $sub)
                        <div class="col-sm-3 col-md-3">
                            <div class="thumbnail" style="border-color: #ffffff">
                              @if ($sub->get('url') !== 'rodos')
                                <a href="{{$sub->get('url')}}">
                              @endif
                            <?php $img = '/img/' . $sub->get("img") ?>
                            <img src="{{url($img)}}" alt="...">
                              @if ($sub->get('url') !== 'rodos')
                                </a>
                              @endif
                            <div class="caption">
                                <h4 style="font-family: 'Raleway', sans-serif;">{{$sub->get("title")}} / {{$sub->get("coments")}}</h4>
                            </div>
                        </div>
                      </div>
                    @endforeach
                </div>
            </div>

        </main>

        <footer>
            @include("footer")
        </footer>
        @include("script")
    </body>
</html>
