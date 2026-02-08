<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>回文检查器</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f0f0f0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            margin: 10px 0;
        }
        button {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background-color: #45a049;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔄 回文检查器</h1>
        <p style="text-align: center; color: #666;">输入文字，检查是否是回文</p>
        
        <form method="POST" action="">
            <input type="text" name="text" placeholder="输入文字..." 
                   value="<?php echo isset($_POST['text']) ? htmlspecialchars($_POST['text']) : ''; ?>" required>
            <button type="submit">检查</button>
        </form>

        <?php
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['text'])) {
            $inputText = $_POST['text'];
            
            // Logic 类
            class Logic {
                private $str;
                
                public function __construct($str) {
                    $this->str = $str;
                }
                
                public function listStr() {
                    $e = [];
                    for ($i = 0; $i < mb_strlen($this->str); $i++) {
                        $e[] = mb_substr($this->str, $i, 1);
                    }
                    return $e;
                }
                
                public function reverseList($list) {
                    $newList = [];
                    for ($i = count($list) - 1; $i >= 0; $i--) {
                        $newList[] = $list[$i];
                    }
                    return $newList;
                }
                
                public function checkPalindrome() {
                    $list1 = $this->listStr();
                    $list2 = $this->reverseList($list1);
                    return json_encode($list1) === json_encode($list2);
                }
            }
            
            $logic = new Logic($inputText);
            $isPalindrome = $logic->checkPalindrome();
            
            if ($isPalindrome) {
                echo '<div class="result success"> "' . htmlspecialchars($inputText) . '" 是回文！</div>';
            } else {
                echo '<div class="result error"> "' . htmlspecialchars($inputText) . '" 不是回文</div>';
            }
        }
        ?>
    </div>
</body>
</html>