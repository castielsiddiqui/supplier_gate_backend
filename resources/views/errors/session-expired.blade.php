<!DOCTYPE html>
<html>
<head>
    <title>HRFlo Not found</title>
    <link href="//fonts.googleapis.com/css?family=Lato:100" rel="stylesheet" type="text/css">
    <link href="{{ URL::asset('assets/css/vendor/bootstrap.min.css')}}" rel="stylesheet"
          type="text/css"/>
    <style>
        html, body {
            height: 100%;
        }

        body {
            margin: 0;
            padding: 0;
            width: 100%;
            display: table;

            font-family: 'Lato';
        }

        .top-container {
            text-align: center;
            display: table-row;
            vertical-align: bottom;
        }

        .middle-container {
            text-align: center;
            display: table-row;
            vertical-align: middle;
        }

        .bottom-container {
            text-align: center;
            display: table-row;
            vertical-align: top;
        }

        .content {
            text-align: center;
            display: inline-block;
        }

        .title {
            margin-top: 50px;
            font-size: 96px;
            font-weight: 100;
        }
    </style>
    <style>
        .bolder {
            font-weight: 600;
        }
    </style>
    <script>
        (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
                    (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
                m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
        })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

        ga('create', 'UA-77743369-3', 'auto');
        ga('send', 'pageview');

    </script>
</head>
<body>
<div class="container-fluid text-center">
    <div class="row" id="top">
        <div class="title">HRFlo [404]</div>
    </div>
    <div class="row" id="mid">
        <div class="col-xs-12">
            <div class="well well-lg">
                <div class="h1 bolder">
                    Your Session has expired<br>
                    Kindly login again
                </div>
            </div>
        </div>
        <div class="col-xs-12">
            <div class="btn-group">
                <a href="{{ URL::to('/login') }}" class="btn btn-default btn-lg bolder">
                    Employees
                </a>
                <a href="{{ URL::to('/admin') }}" class="btn btn-default btn-lg bolder">
                    HR Administrators
                </a>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="{{ URL::asset('js/jquery-2.1.4.min.js')}}"></script>
<script type="text/javascript" src="{{ URL::asset('js/bootstrap.js')}}"></script>

</body>
</html>
