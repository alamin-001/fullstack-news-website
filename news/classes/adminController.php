<?php
class adminController{
    public function __construct(public $articleTable, 
                                public $categoryTable,
                                public $contactTable,
                                public $staffTable){}

    public function home(){

        if (isset($_POST['submit'])) {
            $staff= $this->staffTable->findby('username', $_POST['staff']['username']);
            if (count($staff) > 0 && password_verify($_POST['staff']['password'], $staff[0]['password'])) {
                $_SESSION['loggedin'] = true;
                $_SESSION['staff'] = $staff[0];
                if ($staff[0]['username'] === 'admin' && strtoupper($staff[0]['owner']) === 'YES') {                
                    $_SESSION['owner'] = true;
                }
                
        
                // $_SESSION['username'] = $_POST['staff']['username'];
            }
            else{
                return[
                    'title' => 'Northampton News - Admin',
                    'content' => 'Incorrect Username or Password',
                    'templateName' => '../adminTemplate/login-form.html.php',
                    'templateVars' => []       ];
            }
            // if ($_POST['username'] === 'admin' && $_POST['password'] === 'letmein') {
            //     $_SESSION['loggedin'] = true;
            // }
        }

        if (isset($_SESSION['loggedin'])) {
            // $content = $_SESSION['staff_id'];
            return[
                'title' => 'Northampton News - Admin',
                'content' => '',
                'templateName' => '../adminTemplate/success.html.php',
                'templateVars' => ['message' => 'Welcome back. Please choose an option from the left']       ];
            
        } 
        else {
            return[
                'title' => 'Northampton News - Admin',
                'content' => '',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => []       ];

        }

    }

    // public function editAddarticle(){


    //     if (isset($_SESSION['loggedin'])){
    //         if (isset($_POST['submit'])){
    //             if (isset($_GET['id'])){
    //                 $record = $_POST['article'];
    //                 $record['id'] = $_GET['id'];
    //                 $record['date'] = (new DateTime())->format('Y-m-d H:i:s');

    //                 $record['staff_id'] = $_SESSION['staff']['id'];
    //                 $this->articleTable->save($record);
    //                 return[
    //                     'title' => 'Northampton News - Admin',
    //                     'templateName' => '../adminTemplate/success.html.php',
    //                     'templateVars' => ['message' => 'Article Updated Successfully'],       
    //                     'content' => ''];

    //             }
    //             else{
    //                 $record = $_POST['article'];
    //                 $record['date'] = (new DateTime())->format('Y-m-d H:i:s');
    //                 // $record['author'] = $_SESSION['staff']['username'];
    //                 $record['staff_id'] = $_SESSION['staff']['id'];
    //                 $this->articleTable->save($record);

    //                 return[
    //                     'title' => 'Northampton News - Admin',
    //                     'templateName' => '../adminTemplate/success.html.php',
    //                     'templateVars' => ['message' => 'Article Added Successfully'],       
    //                     'content' => ''];
    //             }
    //         }
    //         else{

    //             if (isset($_GET['id'])){
    //                 $article = $this->articleTable->findBy('id', $_GET['id'])[0];
    //                 $categories = $this->categoryTable->find();
    //                 $header = 'Edit Article';
    //                 $article = $article;
    //                 return[
    //                     'title' => 'Northampton News - Admin',
    //                     'templateName' => '../adminTemplate/editAddarticle.html.php',
    //                     'templateVars' => ['article' => $article, 'header' => $header, 'categories' => $categories],       
    //                     'content' => ''];
    //             }
    //             else{
    //                 $header = 'Add Article';
    //                 $categories = $this->categoryTable->find();
    //                 $article = null;
    //                 return[
    //                     'title' => 'Northampton News - Admin',
    //                     'templateName' => '../adminTemplate/editAddarticle.html.php',
    //                     'templateVars' => ['article' => $article, 'header' => $header , 'categories' => $categories],       
    //                     'content' => ''];
    //             }
    //         }
    //     }
    //     else{
    //         return[
    //             'title' => 'Northampton News - Admin',
    //             'templateName' => '../adminTemplate/login-form.html.php',
    //             'templateVars' => [],       
    //             'content' => ''];
    //     }
        
    // }
    public function editAddarticle() {
        if (isset($_SESSION['loggedin'])) {
            if (isset($_POST['submit'])) {
                $record = $_POST['article'];
    
                // Handle file upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = 'uploads/articles/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    $fileName = uniqid() . '-' . basename($_FILES['image']['name']);
                    $filePath = $uploadDir . $fileName;
    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
                        $record['image'] = $filePath;
                    }
                }
    
                $record['date'] = (new DateTime())->format('Y-m-d H:i:s');
                $record['staff_id'] = $_SESSION['staff']['id'];
    
                if (isset($_GET['id'])) {
                    $record['id'] = $_GET['id'];
                    $message = 'Article Updated Successfully';
                } else {
                    $message = 'Article Added Successfully';
                }
    
                $this->articleTable->save($record);
    
                return [
                    'title' => 'Northampton News - Admin',
                    'templateName' => '../adminTemplate/success.html.php',
                    'templateVars' => ['message' => $message],
                    'content' => ''
                ];
            } else {
                $header = isset($_GET['id']) ? 'Edit Article' : 'Add Article';
                $categories = $this->categoryTable->find();
                $article = isset($_GET['id']) ? $this->articleTable->findBy('id', $_GET['id'])[0] : null;
    
                return [
                    'title' => 'Northampton News - Admin',
                    'templateName' => '../adminTemplate/editAddarticle.html.php',
                    'templateVars' => ['article' => $article, 'header' => $header, 'categories' => $categories],
                    'content' => ''
                ];
            }
        } else {
            return [
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => [],
                'content' => ''
            ];
        }
    }
    

    public function editAddcategory(){


        if (isset($_SESSION['loggedin'])){
            if(isset($_POST['submit'])){
                if(isset($_GET['id'])){
                    $record = $_POST['category'];
                    $record['id'] = $_GET['id'];
                    $this->categoryTable->save($record);
                    return[
                        'title' => 'Northampton News - Admin',
                        'templateName' => '../adminTemplate/success.html.php',
                        'templateVars' => ['message' => 'Category Updated Successfully'],       
                        'content' => ''
                        ];
                }
                else{
                    $record = $_POST['category'];
                    $this->categoryTable->save($record);
                    return[
                        'title' => 'Northampton News - Admin',
                        'templateName' => '../adminTemplate/success.html.php',
                        'templateVars' => [ 'message' => 'Category Added Successfully'],       
                        'content' => ''];
                }
            }
            else{
                if(isset($_GET['id'])){
                    $category = $this->categoryTable->findBy('id', $_GET['id']);
                    $category = $category[0];
                    $header = 'Edit Category';
                    return[
                        'title' => 'Northampton News - Admin',
                        'templateName' => '../adminTemplate/editAddcategory.html.php',
                        'templateVars' => ['category' => $category, 'header' => $header],       
                        'content' => ''];
                }
                else{
                    $header = 'Add Category';
                    $category = null;
                    return[
                        'title' => 'Northampton News - Admin',
                        'templateName' => '../adminTemplate/editAddcategory.html.php',
                        'templateVars' => ['category' => $category, 'header' => $header],       
                        'content' => ''];
                } 
            }
        }
        else{
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => [],       
                'content' => ''];
        }
    }

    public function deletearticle(){


        if (isset($_SESSION['loggedin'])){
                $this->articleTable->delete('id', $_GET['id']);
                return[
                    'title' => 'Northampton News - Admin',
                    'templateName' => '../adminTemplate/success.html.php',
                    'templateVars' => ['message' => 'Article Deleted Successfully'],       
                    'content' => ''];
        }
        else{
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => [],       
                'content' => ''];
        }
    }

    public function deletecategory(){

        $sidebar = loadTemplate('../adminTemplate/sidebar.html.php', []);

        if (isset($_SESSION['loggedin'])){
                $this->categoryTable->delete('id', $_GET['id']);
                return[
                    'title' => 'Northampton News - Admin',
                    'templateName' => '../adminTemplate/success.html.php',
                    'templateVars' => ['message' => 'Category Deleted Successfully'],       
                    'content' => ''];
        }
        else{
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => [],       
                'content' => ''];
        }
    }

    public function articles(){
        $sidebar = loadTemplate('../adminTemplate/sidebar.html.php', []);

        if (isset($_SESSION['loggedin'])) {
            $stmt = $this->articleTable->find();
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/articles.html.php',
                'templateVars' => ['stmt' => $stmt],       
                'content' => ''];
        } 
        else {
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => [],       
                'content' => ''];
        }
    }

    public function categories(){
        $sidebar = loadTemplate('../adminTemplate/sidebar.html.php', []);

        if (isset($_SESSION['loggedin'])) {
            $stmt = $this->categoryTable->find();
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/categories.html.php',
                'templateVars' => ['stmt' => $stmt],       
                'content' => ''];
        } 
        else {
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => [],       
                'content' => ''];
        }
    }
    public function logout(){
        $sidebar = loadTemplate('../adminTemplate/sidebar.html.php', []);
        unset($_SESSION['loggedin']);
        unset($_SESSION['owner']);
        return[
            'title' => 'Northampton News - User Logout',
            'content' => '',
            'templateName' => '../adminTemplate/success.html.php',
            'templateVars' => ['message' => 'You are now logged out']       ];
        }


    public function contact(){
        $sidebar = loadTemplate('../adminTemplate/sidebar.html.php', []);
        $stmt = $this->contactTable->find();
        if(isset($_SESSION['loggedin'])){
            return[
                'title' => 'Northampton News - Admin',
                'content' => '',
                'templateName' => '../adminTemplate/contact.html.php',
                'templateVars' => [ 'stmt' => $stmt]       ];
    
        }
        else{
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => [],       
                'content' => ''];

        }
    }
    public function viewContact(){
        $stmt = $this->contactTable->findBy('id', $_GET['id']);
        if(isset($_SESSION['loggedin'])){
            if (isset($_POST['submit'])){
                $record = $_POST['contact'];
                // $record['id'] = $_GET['id'];
                // var_dump($record);
                $this->contactTable->update($record);
                return[
                    'title' => 'Northampton News - Admin',
                    'templateName' => '../adminTemplate/success.html.php',
                    'templateVars' => ['message' => 'Response Registered Successfully'],       
                    'content' => ''];
            }
            else{
            return[
                'title' => 'Northampton News - Admin',
                'content' => '',
                'templateName' => '../adminTemplate/viewContact.html.php',
                'templateVars' => [ 'stmt' => $stmt]   ];
            }
        }
        else{
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => [],       
                'content' => ''];
        }
    }
    public function staff(){
        $sidebar = loadTemplate('../adminTemplate/sidebar.html.php', []);
        if(isset($_SESSION['loggedin'])){
            if(isset($_SESSION['owner'])){
                $stmt = $this->staffTable->find();
                return[
                    'title' => 'Northampton News - Admin',
                    'content' => '',
                    'templateName' => '../adminTemplate/staff.html.php',
                    'templateVars' => [ 'stmt' => $stmt]       ];
        }
        else{
            return[
                'title' => 'Northampton News - Admin',
                'content' => '',
                'templateName' => '../adminTemplate/success.html.php',
                'templateVars' => ['message' => 'You do not have permission to view staff'],       
                ];
        }
    }
        else{
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => [],       
                'content' => ''];
        }
    }
    public function addStaff(){

        if(isset($_SESSION['loggedin'])){
            if(isset($_SESSION['owner'])){
                if(isset($_POST['submit'])){
                
                    $record = $_POST['staff'];
                    $record['password'] = password_hash($record['password'], PASSWORD_DEFAULT);
                    $this->staffTable->save($record);
                    return[
                        'title' => 'Northampton News - Admin',
                        'templateName' => '../adminTemplate/success.html.php',
                        'templateVars' => ['message' => 'Staff Added Successfully'],       
                        'content' => ''];
                }
            
                else{
                    return[
                        'title' => 'Northampton News - Admin',
                        'content' => '',
                        'templateName' => '../adminTemplate/addStaff.html.php',
                        'templateVars' => []       ];}
            }
            else{
                return[
                    'title' => 'Northampton News - Admin',
                    'content' => '',
                    'templateName' => '../adminTemplate/success.html.php',
                    'templateVars' => ['message' => 'You do not have permission to add staff'],       
                    ];
            }   
        }
        else{
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => [],       
                'content' => ''];
        }
    }
    public function deleteStaff(){

        if (isset($_SESSION['loggedin'])){
            if(isset($_SESSION['owner'])){
                $this->staffTable->delete('id', $_GET['id']);
                return[
                    'title' => 'Northampton News - Admin',
                    'templateName' => '../adminTemplate/success.html.php',
                    'templateVars' => ['message' => 'Staff Deleted Successfully'],       
                    'content' => ''];
            }
            else{
                return[
                    'title' => 'Northampton News - Admin',
                    'templateName' => '../adminTemplate/success.html.php',
                    'templateVars' => ['message' => 'You do not have permission to delete staff'],       
                    'content' => ''];
            }
        }
        else{
            return[
                'title' => 'Northampton News - Admin',
                'templateName' => '../adminTemplate/login-form.html.php',
                'templateVars' => [],       
                'content' => ''];
        }
    }

}