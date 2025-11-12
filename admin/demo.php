<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback System</title>
    <style>
        /* Include your CSS styles here */
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            var semesterCounter = 1;

            $('#generate-semesters').click(function() {
                var semesterCount = $('#semester-count').val();
                var semesterContainer = $('#semester-container');
                semesterContainer.empty();

                for (var i = 1; i <= semesterCount; i++) {
                    generateSemesterLabelHtml(i);
                }

                semesterCounter = semesterCount; // Update the semester counter
            });

            $('#add-semester').click(function() {
                semesterCounter++;
                generateSemesterLabelHtml(semesterCounter);
            });

            function generateSemesterLabelHtml(semesterIndex) {
                var semesterHtml = '<div class="form-group">' +
                    '<label id="semester-label' + semesterIndex + '">Semester ' + semesterIndex + ':</label>' +
                    '<button type="button" class="generate-subjects" data-semester="' + semesterIndex + '">Add Subjects</button>' +
                    '<button type="button" class="add-subject" data-semester="' + semesterIndex + '">Add Another Subject</button>' +
                    '</div>' +
                    '<div id="subjects-container' + semesterIndex + '" class="subjects-container"></div>';
                $('#semester-container').append(semesterHtml);
            }

            $(document).on('click', '.generate-subjects', function() {
                var semesterIndex = $(this).data('semester');
                var subjectCount = $('#subject-count' + semesterIndex).val();
                var subjectsContainer = $('#subjects-container' + semesterIndex);
                subjectsContainer.empty();

                for (var j = 1; j <= subjectCount; j++) {
                    generateSubjectHtml(semesterIndex, j);
                }
            });

            $(document).on('click', '.add-subject', function() {
                var semesterIndex = $(this).data('semester');
                var subjectsContainer = $('#subjects-container' + semesterIndex);
                var currentSubjectCount = subjectsContainer.children('.form-group').length;
                var newSubjectIndex = currentSubjectCount + 1;
                generateSubjectHtml(semesterIndex, newSubjectIndex);
            });

            function generateSubjectHtml(semesterIndex, subjectIndex) {
                var subjectHtml = '<div class="form-group">' +
                    '<label for="semester' + semesterIndex + '-subject' + subjectIndex + '">Subject ' + subjectIndex + ':</label>' +
                    '<input type="text" id="semester' + semesterIndex + '-subject' + subjectIndex + '" name="semester' + semesterIndex + '-subject' + subjectIndex + '">' +
                    
                    '</div>';
                $('#subjects-container' + semesterIndex).append(subjectHtml);
            }
        });
    </script>
</head>
<body>
    <div class="container">
        <h3>Add Semesters & Subjects</h3>
        <form id="form1" method="post" action="">
            <div id="semester-count-group" class="form-group">
                <label for="semester-count">How many semesters do you want to add?</label>
                <input type="number" id="semester-count" name="semester-count" min="1" value="1">
                <button type="button" id="generate-semesters">Generate Semesters</button>
                <button type="button" id="add-semester">Add Another Semester</button>
            </div>

            <div id="semester-container"></div>

            <button type="submit">Submit</button>

            <table id="result-table" style="display: none;">
                <thead>
                    <tr>
                        <th>Semester</th>
                        <th>Subjects</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </form>
    </div>
</body>
</html>
