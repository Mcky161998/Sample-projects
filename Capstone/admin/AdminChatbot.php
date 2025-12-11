<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'GET' || isset($_GET['archive']) || isset($_GET['data'])) {
    header('Content-Type: application/json; charset=utf-8');
}

$jsonFile = './json files/questions-answers.json';
$archiveFile = './json files/archive-questions-answers.json';

function readJsonFile($filePath) {
    if (!file_exists($filePath)) {
        return [];
    }
    
    $content = file_get_contents($filePath);
    if ($content === false) {
        throw new Exception("Failed to read file: $filePath");
    }
    
    $data = json_decode($content, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Invalid JSON in file: $filePath - " . json_last_error_msg());
    }
    
    return $data ?: [];
}

function writeJsonFile($filePath, $data) {
    $dir = dirname($filePath);
    if (!is_dir($dir)) {
        if (!mkdir($dir, 0755, true)) {
            throw new Exception("Failed to create directory: $dir");
        }
    }
    
    $jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($jsonData === false) {
        throw new Exception("Failed to encode JSON data: " . json_last_error_msg());
    }
    
    if (file_put_contents($filePath, $jsonData, LOCK_EX) === false) {
        throw new Exception("Failed to write file: $filePath");
    }
}

function sendJsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function sendErrorResponse($message, $statusCode = 400) {
    sendJsonResponse(['error' => $message], $statusCode);
}

function validateInput($data, $required = []) {
    foreach ($required as $field) {
        if (!isset($data[$field]) || (is_string($data[$field]) && trim($data[$field]) === '')) {
            throw new Exception("Required field '$field' is missing or empty");
        }
    }
    return true;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if (isset($_GET['archive']) && $_GET['archive'] === 'true') {
            $data = readJsonFile($archiveFile);
            sendJsonResponse($data);
        } elseif (isset($_GET['data']) && $_GET['data'] === 'true') {
            $data = readJsonFile($jsonFile);
            sendJsonResponse($data);
        } elseif (empty($_GET)) {
        } else {
            $data = readJsonFile($jsonFile);
            sendJsonResponse($data);
        }
    }

    elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = file_get_contents('php://input');
        if ($input === false) {
            sendErrorResponse('Failed to read request body', 500);
        }

        $requestData = json_decode($input, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            sendErrorResponse('Invalid JSON in request: ' . json_last_error_msg());
        }

        if (isset($requestData['question'])) {
            $userQuestion = trim($requestData['question']);
            if (empty($userQuestion)) {
                sendErrorResponse('Question cannot be empty');
            }

            $userQuestion = strtolower($userQuestion);
            $data = readJsonFile($jsonFile);
            $response = ['answer' => "Sorry, I don't have an answer for that."];

            foreach ($data as $category => $qa) {
                if (isset($qa['questions']) && is_array($qa['questions'])) {
                    foreach ($qa['questions'] as $dbQuestion) {
                        $dbQuestion = strtolower(trim($dbQuestion));
                        $cleanDbQuestion = html_entity_decode(strip_tags($dbQuestion));
                        $cleanUserQuestion = html_entity_decode(strip_tags($userQuestion));

                        if (strpos($cleanDbQuestion, $cleanUserQuestion) !== false || 
                            strpos($cleanUserQuestion, $cleanDbQuestion) !== false) {
                            $response['answer'] = $qa['answer'];
                            break 2;
                        }
                    }
                }
            }

            sendJsonResponse($response);
        }

        elseif (isset($requestData['action']) && isset($requestData['categories'])) {
            $action = $requestData['action'];
            $selectedCategories = $requestData['categories'];

            if (!in_array($action, ['archive', 'restore'])) {
                sendErrorResponse('Invalid action. Must be "archive" or "restore"');
            }

            if (!is_array($selectedCategories) || empty($selectedCategories)) {
                sendErrorResponse('Categories must be a non-empty array');
            }

            $data = readJsonFile($jsonFile);
            $archiveData = readJsonFile($archiveFile);

            if ($action === 'archive') {
                foreach ($selectedCategories as $category) {
                    if (isset($data[$category])) {
                        $archiveData[$category] = $data[$category];
                        unset($data[$category]);
                    }
                }
            } elseif ($action === 'restore') {
                foreach ($selectedCategories as $category) {
                    if (isset($archiveData[$category])) {
                        $data[$category] = $archiveData[$category];
                        unset($archiveData[$category]);
                    }
                }
            }

            writeJsonFile($jsonFile, $data);
            writeJsonFile($archiveFile, $archiveData);

            http_response_code(204);
            exit;
        } else {
            sendErrorResponse('Invalid request data');
        }
    }

    elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
        $input = file_get_contents('php://input');
        if ($input === false) {
            sendErrorResponse('Failed to read request body', 500);
        }

        $newCategoryData = json_decode($input, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            sendErrorResponse('Invalid JSON in request: ' . json_last_error_msg());
        }

        try {
            validateInput($newCategoryData, ['category', 'questions', 'answer']);
        } catch (Exception $e) {
            sendErrorResponse($e->getMessage());
        }

        $newCategoryName = trim($newCategoryData['category']);
        $originalCategoryName = isset($newCategoryData['originalCategory']) ? trim($newCategoryData['originalCategory']) : $newCategoryName;
        $questions = $newCategoryData['questions'];
        $answer = trim($newCategoryData['answer']);

        if (!is_array($questions) || empty($questions)) {
            sendErrorResponse('Questions must be a non-empty array');
        }

        $questions = array_filter(array_map('trim', $questions));
        if (empty($questions)) {
            sendErrorResponse('At least one valid question is required');
        }

        $data = readJsonFile($jsonFile);

        if (
            strtolower($originalCategoryName) !== strtolower($newCategoryName) &&
            isset($data[$originalCategoryName])
        ) {
            unset($data[$originalCategoryName]);
        }

        $data[$newCategoryName] = [
            'questions' => $questions,
            'answer' => $answer
        ];

        $message = (strtolower($originalCategoryName) === strtolower($newCategoryName)) ? 'Category updated successfully' : 'Category added successfully';

        writeJsonFile($jsonFile, $data);
        sendJsonResponse(['message' => $message]);
    }
    else {
        sendErrorResponse('Method not allowed', 405);
    }

} catch (Exception $e) {
    error_log("Chatbot Admin Error: " . $e->getMessage());
    sendErrorResponse('An error occurred: ' . $e->getMessage(), 500);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Chatbot</title>
    <link rel="stylesheet" href="../admin/css/adminChatbotstyles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Chatbot Contents</h1>
        </header>

        <main>
            <div class="card">
                <div class="card-header">
                    <h2>Manage Categories</h2>
                    <div class="actions">
                        <button class="btn btn-primary" onclick="openAddCategoryModal()">Add Category</button>
                        <button class="btn btn-danger" onclick="archiveCategory()">Archive Category</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="form-group">

                        <label for="category">Select Category:</label>
                        <select id="category" onchange="loadCategoryData()">
                            <option value="" disabled selected>-- Select a Category --</option>

                            
                        </select>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Edit Content</h2>
                    <button class="btn btn-success" id="saveChangesButton" disabled>Save Changes</button>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="jsonDataCategory">Category</label>
                        <input type="text" id="jsonDataCategory" class="form-control" placeholder="Category will display here...." disabled>
                    </div>
                    <div class="form-group">
                        <label for="jsonDataQuestions">Questions</label>
                        <textarea id="jsonDataQuestions" class="form-control" rows="5" placeholder="Questions will display here...." disabled></textarea>
                    </div>
                    <div class="form-group">
                        <label for="jsonDataAnswers">Answer</label>
                        <textarea id="jsonDataAnswers" class="form-control" rows="5" placeholder="Answer will display here...." disabled></textarea>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Archived</h2>
                </div>
                <div class="card-body">
                    <div id="archiveCategoryList"></div>
                    <div id="restoreErrorMessage" class="error-message" style="display: none;"></div>
                    <button class="btn btn-secondary" onclick="submitRestore()">Restore Selected</button>
                </div>
            </div>
        </main>
    </div>

    <!-- Modals -->
    <div class="modal" id="addCategoryModal">
        <div class="modal-content">
            <span class="close" onclick="closeAddCategoryModal()">&times;</span>
            <h2>Add New Category</h2>
            <div class="form-group">
                <label for="newcategory">Category:</label>
                <input type="text" class="form-control" id="newcategory" placeholder="Enter category...">
                <div id="categoryErrorMessage" class="error-message" style="display: none;"></div>
                <div id="categoryErrorMessage1" class="error-message" style="display: none;"></div>
            </div>
            <div class="form-group">
                <label for="newquestions">Questions: <span>(one per line)</span></label>
                <textarea class="form-control" id="newquestions" rows="4" placeholder="Enter questions..."></textarea>
                <div id="questionsErrorMessage" class="error-message" style="display: none;"></div>
            </div>
            <div class="form-group">
                <label for="newanswer">Answer:</label>
                <textarea class="form-control" id="newanswer" rows="4" placeholder="Enter answer..."></textarea>
                <div id="answerErrorMessage" class="error-message" style="display: none;"></div>
            </div>
            <div class="modal-actions">
                <button class="btn btn-primary" onclick="submitCategory()">Submit</button>
                <button class="btn btn-secondary" onclick="closeAddCategoryModal()">Close</button>
            </div>
        </div>
    </div>

    <div class="modal" id="archiveCategoryModal">
        <div class="modal-content">
            <span class="close" onclick="closeArchiveModal()">&times;</span>
            <h2>Archive Categories</h2>
            <div id="categoryList"></div>
            <div id="archiveErrorMessage" class="error-message" style="display: none;"></div>
            <div class="modal-actions">
                <button class="btn btn-danger" onclick="submitArchive()">Archive Selected</button>
                <button class="btn btn-secondary" onclick="closeArchiveModal()">Close</button>
            </div>
        </div>
    </div>

    <!-- Notification Modals -->
    <div id="notificationModal" class="modal">
        <div class="modal-content">
            <p id="notificationMessage"></p>
        </div>
    </div>

    <script>
        let initialCategory = '';  
        let initialQuestions = ''; 
        let initialAnswers = ''; 

        // Fetch categories 
        async function fetchCategories() {
            try {
                const response = await fetch('AdminChatbot.php?data=true');
                if (!response.ok) throw new Error('Network response was not ok');
                const data = await response.json();

                const categorySelect = document.getElementById('category');
                Object.keys(data).forEach(category => {
                    const option = document.createElement('option');
                    option.value = category;
                    option.textContent = category.replace(/_/g, ' ');
                    categorySelect.appendChild(option);
                });
            } catch (error) {
                console.error('Error fetching the JSON data:', error);
                showNotification('Failed to load categories.');
            }
        }

    // Load questions, answers, and category name for the selected category
    async function loadCategoryData() {
        const category = document.getElementById('category').value;

        try {
            const response = await fetch('AdminChatbot.php?data=true');
            if (!response.ok) throw new Error('Network response was not ok');
            const data = await response.json();

            const selectedCategoryData = data[category];
            if (selectedCategoryData) {
                // Replace <br> with \n and &nbsp; with regular spaces for display
                const formattedAnswer = selectedCategoryData.answer
                    .replace(/<br\s*\/?>/gi, '\n')
                    .replace(/&nbsp;/g, ' ');  // Converts &nbsp; to spaces for text area display

                const formattedQuestions = selectedCategoryData.questions
                    .map(q => q.replace(/<br\s*\/?>/gi, '\n').replace(/&nbsp;/g, ' '))
                    .join('\n');

                document.getElementById('jsonDataCategory').value = category.replace(/_/g, ' ');
                document.getElementById('jsonDataQuestions').value = formattedQuestions;
                document.getElementById('jsonDataAnswers').value = formattedAnswer;

                initialCategory = category.replace(/_/g, ' ');
                initialQuestions = formattedQuestions;
                initialAnswers = formattedAnswer;

                document.getElementById('jsonDataCategory').disabled = false;
                document.getElementById('jsonDataQuestions').disabled = false;
                document.getElementById('jsonDataAnswers').disabled = false;
            } else {
                document.getElementById('jsonDataCategory').value = 'No category selected.';
                document.getElementById('jsonDataQuestions').value = 'No questions available.';
                document.getElementById('jsonDataAnswers').value = 'No answer available.';

                document.getElementById('jsonDataCategory').disabled = true;
                document.getElementById('jsonDataQuestions').disabled = true;
                document.getElementById('jsonDataAnswers').disabled = true;
            }
        } catch (error) {
            console.error('Error fetching the JSON data:', error);
            document.getElementById('jsonDataCategory').value = 'Failed to load data.';
            document.getElementById('jsonDataQuestions').value = 'Failed to load data.';
            document.getElementById('jsonDataAnswers').value = 'Failed to load data.';

            document.getElementById('jsonDataCategory').disabled = true;
            document.getElementById('jsonDataQuestions').disabled = true;
            document.getElementById('jsonDataAnswers').disabled = true;
        }

        toggleSaveButton();
    }


    // Save changes to the backend with support for multiple spaces
    async function saveChanges() {

        const category = document.getElementById('jsonDataCategory').value;
        
        const updatedQuestions = document.getElementById('jsonDataQuestions').value
            .split('\n')
            .filter(Boolean)
            .map(question => question.replace(/ /g, '&nbsp;').replace(/\n/g, '<br>')); 

        const updatedAnswer = document.getElementById('jsonDataAnswers').value
            .replace(/ /g, '&nbsp;')  
            .replace(/\n/g, '<br>');  

        try {
            const response = await fetch('AdminChatbot.php?data=true', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    category: category,                
                    originalCategory: initialCategory,
                    questions: updatedQuestions,
                    answer: updatedAnswer
                })
            });

            if (!response.ok) throw new Error('Failed to save changes');

            showNotification('Changes Successfully Applied', true);
        } catch (error) {
            console.error('Error saving changes:', error);
            showNotification('Failed to save changes.');
        }
    }


    // Function to enable or disable the save button based on input
    function toggleSaveButton() {
        const categoryInput = document.getElementById('jsonDataCategory').value.trim();
        const questionsInput = document.getElementById('jsonDataQuestions').value.trim();
        const answersInput = document.getElementById('jsonDataAnswers').value.trim();
        const saveButton = document.getElementById('saveChangesButton'); 

        const isEdited = categoryInput !== initialCategory || questionsInput !== initialQuestions || answersInput !== initialAnswers;
        saveButton.disabled = !isEdited;
    }


    function showNotification(message, reload = false) {
        const notificationModal = document.getElementById('notificationModal');
        const notificationMessage = document.getElementById('notificationMessage');
        if (notificationModal && notificationMessage) {
            notificationMessage.textContent = message;
            notificationModal.classList.add('modal-active');
            setTimeout(() => {
                notificationModal.classList.remove('modal-active');
                if (reload) {
                    location.reload(); 
                }
            }, 2000); 
        }
    }

    window.onload = () => {
        fetchCategories();
        fetchArchivedCategories();
        document.getElementById('saveChangesButton').disabled = true;
        closeAddCategoryModal();
    }
    

    // Function to open the modal
    function openAddCategoryModal() {
        const modal = document.getElementById("addCategoryModal");
        modal.classList.add('modal-active');
    }

    function closeAddCategoryModal() {
        const modal = document.getElementById("addCategoryModal");
        document.getElementById("newcategory").value = '';
        document.getElementById("newquestions").value = '';
        document.getElementById("newanswer").value = '';

        document.getElementById("newcategory").style.border = '';
        document.getElementById("newquestions").style.border = '';
        document.getElementById("newanswer").style.border = '';

        document.getElementById("categoryErrorMessage").textContent = ''; 
        document.getElementById("categoryErrorMessage1").textContent = ''; 
        document.getElementById("questionsErrorMessage").textContent = '';
        document.getElementById("answerErrorMessage").textContent = ''; 

        modal.classList.remove('modal-active');
    }

    async function submitCategory(event) {
        const newCategoryElement = document.getElementById("newcategory");
        const newQuestionsElement = document.getElementById("newquestions");
        const newAnswerElement = document.getElementById("newanswer");
        const categoryErrorMessage = document.getElementById("categoryErrorMessage");
        const questionsErrorMessage = document.getElementById("questionsErrorMessage");
        const answerErrorMessage = document.getElementById("answerErrorMessage");
        const categoryErrorMessage1 = document.getElementById("categoryErrorMessage1");

        const newCategory = newCategoryElement.value.trim();
        const newQuestions = newQuestionsElement.value.trim().split('\n').map(q => q.trim()).filter(q => q);
        const newAnswer = newAnswerElement.value.trim().replace(/ /g, '&nbsp;').replace(/\n/g, '<br>');

        let valid = true;

        categoryErrorMessage.style.display = 'none';
        categoryErrorMessage1.style.display = 'none';
        questionsErrorMessage.style.display = 'none';
        answerErrorMessage.style.display = 'none';

        if (!newCategory) {
            newCategoryElement.style.border = '2px solid red';
            categoryErrorMessage1.textContent = 'Please enter a category.';
            categoryErrorMessage1.style.display = 'block';
            valid = false;
        }
        if (!newQuestions.length) {
            newQuestionsElement.style.border = '2px solid red';
            questionsErrorMessage.textContent = 'Please enter at least one question.';
            questionsErrorMessage.style.display = 'block';
            valid = false;
        }
        if (!newAnswer) {
            newAnswerElement.style.border = '2px solid red';
            answerErrorMessage.textContent = 'Please enter an answer.';
            answerErrorMessage.style.display = 'block';
            valid = false;
        }

        newCategoryElement.addEventListener('input', () => {
            categoryErrorMessage1.style.display = 'none';
            newCategoryElement.style.border = '';
        });
        newQuestionsElement.addEventListener('input', () => {
            questionsErrorMessage.style.display = 'none';
            newQuestionsElement.style.border = '';
        });
        newAnswerElement.addEventListener('input', () => {
            answerErrorMessage.style.display = 'none';
            newAnswerElement.style.border = '';
        });

        if (valid) {
            try {
                const response = await fetch('AdminChatbot.php?data=true');
                if (!response.ok) throw new Error('Network response was not ok');
                const data = await response.json();

                const existingCategories = Object.keys(data).map(c => c.toLowerCase());
                if (existingCategories.includes(newCategory.toLowerCase())) {
                    newCategoryElement.style.border = '2px solid red';
                    categoryErrorMessage.textContent = 'Category already exists. Please enter a different category.';
                    categoryErrorMessage.style.display = 'block';
                    newCategoryElement.value = '';
                    return;
                }

                const categoryData = {
                    category: newCategory,
                    questions: newQuestions,
                    answer: newAnswer
                };

                const addResponse = await fetch('AdminChatbot.php?data=true', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(categoryData)
                });

                if (addResponse.ok) {
                    closeAddCategoryModal();
                    showNotification('Category Successfully Added', true);
                } else {
                    const error = await addResponse.json();
                    throw new Error(error.error);
                }
            } catch (error) {
                console.error('Failed to submit category:', error.message);
            }
        }
    }

    function archiveCategory() {
        const modal = document.getElementById('archiveCategoryModal');
        modal.classList.add('modal-active');

        fetch('AdminChatbot.php?data=true')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    document.getElementById('categoryList').innerHTML = `<p>${data.error}</p>`;
                    return;
                }

                const categoryListDiv = document.getElementById('categoryList');
                categoryListDiv.innerHTML = ''; 

                const categories = Object.keys(data);
                if (categories.length > 0) {
                    categories.forEach(category => {
                        const wrapperDiv = document.createElement('div');
                        wrapperDiv.classList.add('category-item'); 

                        const checkbox = document.createElement('input');
                        checkbox.type = 'checkbox';
                        checkbox.id = `category-${category}`;
                        checkbox.name = 'category';
                        checkbox.value = category;
                        checkbox.classList.add('category-checkbox'); 

                        const label = document.createElement('label');
                        label.htmlFor = `category-${category}`;
                        label.textContent = category;
                        label.classList.add('category-label'); 

                        wrapperDiv.appendChild(checkbox);
                        wrapperDiv.appendChild(label);

                        wrapperDiv.addEventListener('click', (event) => {
                            if (event.target !== checkbox && event.target !== label) {
                                checkbox.checked = !checkbox.checked; 
                            }
                            clearArchiveErrorMessage();
                        });

                        categoryListDiv.appendChild(wrapperDiv);
                    });
                } else {
                    categoryListDiv.innerHTML = '<p>No categories available.</p>';
                }
            })
            .catch(error => {
                document.getElementById('categoryList').innerHTML = `<p>Error loading categories: ${error.message}</p>`;
            });
    }

    function clearArchiveErrorMessage() {
        const archiveErrorMessageContainer = document.getElementById("archiveErrorMessage");
        archiveErrorMessageContainer.textContent = ''; 
        archiveErrorMessageContainer.style.display = 'none'; 
    }

    function closeArchiveModal() {
        document.getElementById('archiveCategoryModal').classList.remove('modal-active');
        clearArchiveErrorMessage();
    }

    function submitArchive() {
        const selectedCategories = [];
        const checkboxes = document.querySelectorAll('input[name="category"]:checked');

        checkboxes.forEach(checkbox => {
            selectedCategories.push(checkbox.value);
        });

        const archiveErrorMessageContainer = document.getElementById("archiveErrorMessage");
        archiveErrorMessageContainer.textContent = ''; 
        archiveErrorMessageContainer.style.display = 'none'; 

        if (selectedCategories.length === 0) {
            archiveErrorMessageContainer.textContent = 'Please select at least one category to archive.';
            archiveErrorMessageContainer.style.display = 'block'; 
            return;
        }

        fetch('AdminChatbot.php?data=true', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'archive', 
                categories: selectedCategories 
            }),
        })
        .then(response => {
            if (response.ok) {
                closeArchiveModal();
                showNotification('Archived Successfully', true);
            } else {
                return response.json().then(data => { throw new Error(data.error); });
            }
        })
        .catch(error => {
            archiveErrorMessageContainer.textContent = 'Error archiving categories: ' + error.message; 
            archiveErrorMessageContainer.style.display = 'block'; 
        });
    }

    async function fetchArchivedCategories() {
        try {
            const response = await fetch('AdminChatbot.php?archive=true');
            if (!response.ok) throw new Error('Network response was not ok');

            const data = await response.json();
            const archiveCategoryList = document.getElementById('archiveCategoryList');
            archiveCategoryList.innerHTML = ''; 

            if (data.error) {
                archiveCategoryList.textContent = data.error; 
                return;
            }

            const selectAllDiv = document.createElement('div');
            selectAllDiv.classList.add('restoreArchiveCategoryAll');

            const selectAllCheckbox = document.createElement('input');
            selectAllCheckbox.type = 'checkbox'; 
            selectAllCheckbox.id = 'selectAll'; 
            selectAllCheckbox.classList.add('selectAllCheckbox');

            const selectAllLabel = document.createElement('label');
            selectAllLabel.htmlFor = 'selectAll';
            selectAllLabel.textContent = 'Select All'; 

            selectAllDiv.appendChild(selectAllCheckbox);
            selectAllDiv.appendChild(selectAllLabel);

            archiveCategoryList.before(selectAllDiv);

            selectAllCheckbox.addEventListener('change', () => {
                const checkboxes = document.querySelectorAll('#archiveCategoryList input[type="checkbox"]');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = selectAllCheckbox.checked;
                });
            });

            Object.keys(data).forEach(category => {
                const div = document.createElement('div');
                div.classList.add('restoreArchiveCategory');

                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox'; 
                checkbox.id = category;
                checkbox.value = category; 

                const label = document.createElement('label');
                label.htmlFor = category; 
                label.textContent = category.replace(/_/g, ' '); 

                div.appendChild(checkbox);
                div.appendChild(label);

                div.addEventListener('click', () => {
                    checkbox.checked = !checkbox.checked;
                    selectAllCheckbox.checked = [...document.querySelectorAll('#archiveCategoryList input[type="checkbox"]')]
                        .every((cb) => cb.checked);
                    clearRestoreErrorMessage();
                });

                archiveCategoryList.appendChild(div);
            });
        } catch (error) {
            console.error('Error fetching the archived JSON data:', error);
            showNotification('Failed to load archived categories.');
        }
    }

    function clearRestoreErrorMessage() {
        const restoreErrorMessageContainer = document.getElementById("restoreErrorMessage"); 
        restoreErrorMessageContainer.textContent = ''; 
        restoreErrorMessageContainer.style.display = 'none'; 
    }

    function submitRestore() {
        const selectedCategories = []; 
        const restoreErrorMessageContainer = document.getElementById("restoreErrorMessage");
        restoreErrorMessageContainer.textContent = '';
        restoreErrorMessageContainer.style.display = 'none'; 

        document.querySelectorAll('#archiveCategoryList input[type="checkbox"]:checked').forEach((checkbox) => {
            selectedCategories.push(checkbox.value); 
        });

        if (selectedCategories.length === 0) {
            restoreErrorMessageContainer.textContent = 'Please select at least one category to restore.';
            restoreErrorMessageContainer.style.display = 'block'; 
            return; 
        }

        const requestData = {
            action: 'restore',
            categories: selectedCategories
        };

        fetch('AdminChatbot.php?data=true   ', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(requestData) 
        })
        .then(response => {
            if (response.ok) {
                showNotification('Restored Successfully', true); 
            } else {
                return response.json().then(data => {
                    throw new Error(data.error || 'Restore failed.'); 
                });
            }
        })
        .catch(error => {
            showNotification(error.message); 
        });
    }

    document.getElementById("newcategory").addEventListener('input', (e) => e.target.style.border = '');
    document.getElementById("newquestions").addEventListener('input', (e) => e.target.style.border = '');
    document.getElementById("newanswer").addEventListener('input', (e) => e.target.style.border = '');
    document.getElementById('category').addEventListener('change', loadCategoryData);
    document.getElementById('jsonDataCategory').addEventListener('input', toggleSaveButton);
    document.getElementById('jsonDataQuestions').addEventListener('input', toggleSaveButton);   
    document.getElementById('jsonDataAnswers').addEventListener('input', toggleSaveButton);
    document.getElementById('saveChangesButton').addEventListener('click', saveChanges);

</script>
</body>
</html>