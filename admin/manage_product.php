<?php

require('top.inc.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usertype_id = get_safe_value($con, $_POST['usertype_id']);
    $feedtype_id = get_safe_value($con, $_POST['feedtype_id']);
    $questionCount = (int)$_POST['question-count'];

    for ($i = 1; $i <= $questionCount; $i++) {
        $question = get_safe_value($con, $_POST['question' . $i]);
        $options = array();
        $values = array();

        $optionCount = (int)$_POST['option-count' . $i];
        for ($j = 1; $j <= $optionCount; $j++) {
            $option = get_safe_value($con, $_POST['question' . $i . '-option' . $j]);
            $value = get_safe_value($con, $_POST['question' . $i . '-value' . $j]);
            if (!empty($option)) {
                $options[] = $option;
                $values[] = $value;
            }
        }
        $optionsSerialized = serialize($options);
        $valuesSerialized = serialize($values);

        $stmt = $con->prepare("INSERT INTO form1 (usertype_id, feedtype_id, question, options, option_values) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $usertype_id, $feedtype_id, $question, $optionsSerialized, $valuesSerialized);

        if (!$stmt->execute()) {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
    echo "<script>alert('Data has been successfully stored!'); window.location.href='product.php';</script>";
    die();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        h3 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        #result-table {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
        }
        #result-table th, #result-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        #result-table th {
            background-color: #f2f2f2;
            text-align: center;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            var questionCounter = 1;

            $('#usertype_id').change(function() {
                var usertype_id = $(this).val();
                $.ajax({
                    url: 'get_sub_cat.php',
                    type: 'post',
                    data: { usertype_id: usertype_id },
                    success: function(result) {
                        $('#feedtype_id').html(result);
                    }
                });
            });

            $('#generate-questions').click(function() {
                var questionCount = $('#question-count').val();
                var questionContainer = $('#question-container');
                questionContainer.empty();

                for (var i = 1; i <= questionCount; i++) {
                    generateQuestionHtml(i);
                }

                questionCounter = questionCount; // Update the question counter
            });

            $('#add-question').click(function() {
                questionCounter++;
                generateQuestionHtml(questionCounter);
            });

            function generateQuestionHtml(questionIndex) {
                var questionHtml = '<div class="form-group">' +
                    '<label for="question' + questionIndex + '">Question ' + questionIndex + ':</label>' +
                    '<input type="text" id="question' + questionIndex + '" name="question' + questionIndex + '">' +
                    '<label for="option-count' + questionIndex + '">Number of options:</label>' +
                    '<input type="number" id="option-count' + questionIndex + '" name="option-count' + questionIndex + '" min="1" value="1" class="option-count">' +
                    '<button type="button" class="generate-options" data-question="' + questionIndex + '">Add Options</button>' +
                    '<button type="button" class="add-option" data-question="' + questionIndex + '">Add Another Option</button>' +
                    '</div>' +
                    '<div id="options-container' + questionIndex + '" class="options-container"></div>';
                $('#question-container').append(questionHtml);
            }

            $(document).on('click', '.generate-options', function() {
                var questionIndex = $(this).data('question');
                var optionCount = $('#option-count' + questionIndex).val();
                var optionsContainer = $('#options-container' + questionIndex);
                optionsContainer.empty();

                for (var j = 1; j <= optionCount; j++) {
                    generateOptionHtml(questionIndex, j);
                }
            });

            $(document).on('click', '.add-option', function() {
                var questionIndex = $(this).data('question');
                var optionsContainer = $('#options-container' + questionIndex);
                var currentOptionCount = optionsContainer.children('.form-group').length;
                var newOptionIndex = currentOptionCount + 1;
                generateOptionHtml(questionIndex, newOptionIndex);
            });

            function generateOptionHtml(questionIndex, optionIndex) {
                var optionHtml = '<div class="form-group">' +
                    '<label for="question' + questionIndex + '-option' + optionIndex + '">Option ' + optionIndex + ':</label>' +
                    '<input type="text" id="question' + questionIndex + '-option' + optionIndex + '" name="question' + questionIndex + '-option' + optionIndex + '">' +
                    '<label for="question' + questionIndex + '-value' + optionIndex + '">Value ' + optionIndex + ':</label>' +
                    '<input type="text" id="question' + questionIndex + '-value' + optionIndex + '" name="question' + questionIndex + '-value' + optionIndex + '">' +
                    '</div>';
                $('#options-container' + questionIndex).append(optionHtml);
            }

            $('#submit-form').click(function() {
                var questions = [];
                $('#question-container .form-group').each(function() {
                    var questionText = $(this).find('input[type="text"]').first().val();
                    var options = [];
                    $(this).next('.options-container').find('input[type="text"]').each(function() {
                        options.push($(this).val());
                    });

                    if (questionText) {
                        questions.push({ question: questionText, options: options });
                    }
                });

                var resultTable = $('#result-table');
                var resultTableBody = resultTable.find('tbody');
                resultTableBody.empty();

                $.each(questions, function(index, item) {
                    var optionsString = item.options.join(', ');
                    var rowHtml = '<tr>' +
                        '<td>' + item.question + '</td>' +
                        '<td>' + optionsString + '</td>' +
                        '</tr>';
                    resultTableBody.append(rowHtml);
                });

                resultTable.show();
            });
        });
    </script>
</head>
<body>
    <div class="container">
        <h3>Add Questions & Options</h3>
        <form id="form1" method="post" action="">
            <div class="form-group">
                <label for="usertype_id">User Type:</label>
                <select id="usertype_id" name="usertype_id" required>
                    <option value="" disabled selected>Select User Type</option>
                    <?php
                    $res = mysqli_query($con, "select id, usertype from usertype order by usertype asc");
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<option value='" . $row['id'] . "'>" . $row['usertype'] . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="feedtype_id">Feedback Type:</label>
                <select id="feedtype_id" name="feedtype_id" required>
                    <option value="" disabled selected>Select Feedback Type</option>
                    <!-- This will be populated dynamically based on user type selection -->
                </select>
            </div>

            <div id="question-count-group" class="form-group">
                <label for="question-count">How many questions do you want to add?</label>
                <input type="number" id="question-count" name="question-count" min="1" value="1">
                <button type="button" id="generate-questions">Generate Questions</button>
                <button type="button" id="add-question">Add Another Question</button>
            </div>

            <div id="question-container"></div>

            <button type="submit">Submit</button>

            <table id="result-table" style="display: none;">
                <thead>
                    <tr>
                        <th>Question</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </form>
    </div>
</body>
</html>
<?php
require('footer.inc.php');
?>
