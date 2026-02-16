<?php
function showComments($contents){
    echo("<div class='comments'><b> $contents </b></div>");
}

function setData(){
    include 'words.php';
    shuffle($data);
    $word = $data[0][0];
    $meaning = $data[0][1];
    return array($word, $meaning);
}

if (isset($_POST['answer'])) {
    if($_POST['answer'] != $_POST['word']){
        $word = $_POST['word'];
        $meaning = $_POST['meaning'];
        showComments("$meaning は<wbr> $word です");
    } else {
    list($word, $meaning) = setData();
    showComments("Correct!");
    }
} else {
    list($word, $meaning) = setData();
}
?>
<!DOCTYPE html>
<html lang="jp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>単語テスト</title>
    <style>
        html{
            background-color:Aliceblue;
        }
        .question{
            margin-top:30vh;
            margin-bottom:12vh;
            overflow-y: scroll;
            overflow-wrap: anywhere;
        }
        h1{
            text-align:center;
        }
        form{
            text-align:center;
        }
        input{
            height:2.4vw;
            width:48vw;
            font-size:2vw;
            border:1px solid gray;
            border-radius: 24px;
            font-family:system-ui;
            text-transform: lowercase;
            text-indent: 1em;
            text-align:left;
        }
        input:focus {
            outline: none;
        }
        .submit{
            margin-top:6vh;
            width:12vw;
            height:3vw;
            border-radius:1.5vw;
            border:1px solid skyblue;
            background-color:white;
            font-size:1.2vw;
            inset:0;
            color:black;
        }
        .comments{
            position: fixed;
            right:24px;
            top:24px;
            width:600px;
            height:60px;
            border-radius: 12px;
            background-color: white;
            border: 1px solid black;
            text-indent: 1em;
            text-align: left;
            overflow-y: scroll;
            overflow-wrap: anywhere;
            padding-top:24px;
            transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
        }
        .comments b{
            position: absolute;
            top:50%;
            font-size: 1.2rem;
            transform: translateY(-50%);
        }
        @media screen and (max-width:480px) {
            input{
                font-size:16px;
                height:20px;
            }
            .submit{
                width:120px;
                height:24px;
                font-size:16px;
                border-radius:12px;
            }
            .comments{
                inset:1dvw;
                width:98dvw;
            }
        }
    </style>
</head>
<body>
    <script type="text/javascript">
    window.onload = function(){
    document.getElementById("answer").focus();
    document.getElementById("answer").addEventListener('input', function(e) {
        this.value = this.value.toLowerCase();
    });


    var answerInput = document.getElementById("answer");
    answerInput.focus();
    answerInput.addEventListener('input', function(e) {
        // 入力値を小文字に変換
        this.value = this.value.toLowerCase();
        // 日本語が入力されたかどうかを判定
        if (/[\u3000-\u303f\u3040-\u309f\u30a0-\u30ff\uff00-\uff9f]/.test(this.value)) {
            // 日本語が検出された場合、境界線をオレンジ色に変更し、入力内容を消去
            this.style.borderColor = "orange";
            this.value = "";
        } else {
            // 日本語が検出されなかった場合、境界線の色をデフォルトに戻す
            this.style.borderColor = "";
        }
    });



    function hideComments() {
        var comments = document.querySelector('.comments');
        if (comments) {
            comments.style.opacity = '0';
            comments.style.visibility = 'hidden';
        }
    }
    // コメントが表示されている場合、数秒後に非表示にする
    setTimeout(hideComments, 3000); // 3000ミリ秒（3秒）後に非表示にする
    }
    </script>
    <div class="question">
        <h1><?php echo($meaning); ?></h1>
    </div>
    <form action="test.php" method="POST">
        <input type="text" name="answer" id="answer" autocomplete="off" inputmode="text" placeholder="<?php if(strpos($word," ")){echo("※2単語以上");}else{echo(mb_substr($word, 0, 1));}?>" autocapitalize="off"><br>
        <button type="submit" class="submit">Answer</button>
        <input type="hidden" name="word" value="<?php echo($word); ?>">
        <input type="hidden" name="meaning" value="<?php echo($meaning); ?>">
    </form>
</body>
</html>