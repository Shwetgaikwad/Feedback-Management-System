
<?php
require('top.inc.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usertype_id = get_safe_value($con, $_POST['usertype_id']);
    $feedtype_id = get_safe_value($con, $_POST['feedtype_id']);
    $questionCount = (int)$_POST['question-count'];
    $optionCount = (int)$_POST['option-count'];

    for ($i = 1; $i <= $questionCount; $i++) {
        $question = get_safe_value($con, $_POST['question' . $i]);
        $options = array();

        for ($j = 1; $j <= $optionCount; $j++) {
            $option = get_safe_value($con, $_POST['question' . $i . '' . $j]);
            if (!empty($option)) {
                $options[] = $option;
            }
        }
        $optionsSerialized = serialize($options);

        $stmt = $con->prepare("INSERT INTO form (usertype_id, feedtype_id, question, options) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $usertype_id, $feedtype_id, $question, $optionsSerialized);

        if (!$stmt->execute()) {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
    header('Location: product.php');
    die();
}
?>
