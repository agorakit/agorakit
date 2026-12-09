<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
    <meta content="width=device-width" name="viewport" />

    <style type="text/css">
        a.button {
            display: inline-block;
            text-align: center;
            margin-top: 20px;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #e29d27;
            border-radius: 3px;
            color: white;
            font-weight: bold;
            text-decoration: none;
        }


        .agorakit {
            font-family: 'Open sans', 'Georgia', 'Arial';
        }
    </style>

</head>

<body>

    <div class="body agorakit">

        @yield('content')


        <div style="margin-top: 60px; text-align: center">
            <img alt="" height="128" src="{{ route('icon', 128) }}" width="128" />
            <br />
            {{ setting('name') }}
        </div>

    </div>


</body>

</html>
