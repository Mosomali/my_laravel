<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>moha Network</title>
</head>
<body>
  <h2>Currently Available moha</h2>
  {{$greeting}}
  <ul>
    <li>
    <a href="/moha/{{ $mohas[0]['id'] }}">
    {{$mohas[0]["name"]}}
    </a>
    </li>
  </ul>
   <ul>
    <li>
    <a href="/moha/{{$mohas[1]["id"]}}">
    {{$mohas[0]["name"]}}
    </a>
    </li>
  </ul>
</body>
</html>