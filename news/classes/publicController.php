<?php
class publicController{
    public function __construct(public $articleTable, 
                                public $categoryTable,
                                public $contactTable,
                                public $staffTable,
                                public $userTable,
                                public $commentTable) {}
        
    public function home(){

        return[
            'title' => 'Northampton News - Home',
            'sidebar' => '',
            'content' => '',
            'templateName' => '../adminTemplate/success.html.php',
            'templateVars' => [ 'message' => 'Welcome to Northampton News. All the local news and events.']       ];
    }
    public function getSidebar(){
        $categories = $this->categoryTable->find();
        return loadTemplate('../publicTemplate/categories-list.html.php', [
            'categories' => $categories
        ]);
    }
    public function latest(){
    
        $articles = $this->articleTable->find();

        $sidebar = $this->getSidebar();

        $header = '<h2>Latest Articles</h2>';

        return[
            'title' => 'Northampton News - Latest',
            'sidebar' => $sidebar,
            'content' => $header,
            'templateName' => '../publicTemplate/article-list.html.php',
            'templateVars' => ['articles' => $articles]       ];
    }
    public function news(){
        $articles = $this->articleTable->findBy('categoryId', $_GET['id']);
        $categories = $this->categoryTable->find();
        
        $sidebar = $this->getSidebar();
        $categoryName = '';
        foreach($categories as $category){
            if($category['id'] == $_GET['id']){
                $categoryName = $category['name'];
                break;
            }
        }
        $header = '<h2>'.$categoryName.'</h2>';

        return[
            'title' => 'Northampton News - Local News',
            'sidebar' => $sidebar,
            'content' => $header,
            'templateName' => '../publicTemplate/article-list.html.php',
            'templateVars' => ['articles' => $articles]       ];
    }
    public function contact(){
        if(isset($_POST['submit'])){
            $this->contactTable->save($_POST['contact']);
            
            return[
                'title' => 'Northampton News - Contact',
                'sidebar' => '',
                'content' => '',
                'templateName' => '../adminTemplate/success.html.php',
                'templateVars' => ['message' => 'Thank you for your message. We will get back to you as soon as possible!!']       ];
        }
        else{
            return[
                'title' => 'Northampton News - Contact',
                'sidebar' => '',
                'content' => '',
                'templateName' => '../publicTemplate/contact.html.php',
                'templateVars' => []       ];
        }
    }

    public function advertise(){

        return[
            'title' => 'Northampton News - ADVERTISE',
            'sidebar' => '',
            'content' => '',
            'templateName' => '../adminTemplate/success.html.php',
            'templateVars' => ['message' => 'Information about advertisement coming soon']       ];
            require '../adminTemplate/success.html.php';
    }

    public function viewArticle() {
        $articles = $this->articleTable->findBy('id', $_GET['id'])[0] ?? null;
        $comments = $this->commentTable->findBy('article_id', $_GET['id']);
        $author = $this->staffTable->findBy('id', $articles['staff_id'])[0];
        $user = null;
    
        if (!empty($comments)) {
            $user = $this->userTable->findBy('id', $comments[0]['user_id'])[0];
        }
    
        $sidebar = $this->getSidebar();
    
        return [
            'title' => 'Northampton News - ' . $articles['title'],
            'sidebar' => $sidebar,
            'content' => '',
            'templateName' => '../publicTemplate/viewArticle.html.php',
            'templateVars' => ['articles' => $articles, 'comments' => $comments, 'user' => $user , 'author' => $author]
        ];
    }
        public function userRegistration(){
            if(isset($_POST['submit'])){
                $record = $_POST['user'];
                $record['password'] = password_hash($record['password'], PASSWORD_DEFAULT);
                $this->userTable->save($record);

                return[
                    'title' => 'Northampton News - User Registration',
                    'sidebar' => '',
                    'content' => '',
                    'templateName' => '../adminTemplate/success.html.php',
                    'templateVars' => ['message' => 'Thank you for registering',
                                        'loginLink' => 'public/userLogin'
                                        ]       ];
            }
            else{
                return[
                    'title' => 'Northampton News - User Registration',
                    'sidebar' => '',
                    'content' => '',
                    'templateName' => '../publicTemplate/userRegistration.html.php',
                    'templateVars' => []       ];
            }
        }
        public function userLogin(){
            if(isset($_POST['submit'])){
                $user= $this->userTable->findBy('email', $_POST['user']['email']);
                if(count($user) > 0 && password_verify($_POST['user']['password'], $user[0]['password'])){
                    $_SESSION['user'] = $user[0]['id'];
                    $_SESSION['userloggedin'] = true;

                    return[
                        'title' => 'Northampton News - User Login',
                        'sidebar' => '',
                        'content' => '',
                        'templateName' => '../adminTemplate/success.html.php',
                        'templateVars' => ['message' => 'You are now logged in',
                                            'homeLink' => 'public/home']       ];
                }
                else{
                    return[
                        'title' => 'Northampton News - User Login',
                        'sidebar' => '',
                        'content' => 'Incorrect email or password',
                        'templateName' => '../publicTemplate/userLogin.html.php',
                        'templateVars' => []       ];
                }

            }
            else{
                if(isset($_SESSION['userloggedin'])){
                    return[
                        'title' => 'Northampton News - User Login',
                        'sidebar' => '',
                        'content' => '',
                        'templateName' => '../adminTemplate/success.html.php',
                        'templateVars' => ['message' => 'You are already logged in'
                                            ,'homeLink' => 'public/home']       ];
                }
                else{
                return[
                    'title' => 'Northampton News - User Login',
                    'sidebar' => '',
                    'content' => '',
                    'templateName' => '../publicTemplate/userLogin.html.php',
                    'templateVars' => []       ];
                }

            }
        }

        public function userComments(){
            if(isset($_POST['submit'])){
            $_POST['comment']['date'] = (new DateTime())->format('Y-m-d H:i:s');;
                $this->commentTable->save($_POST['comment']);
                header('location: /public/viewArticle?id='.$_POST['comment']['article_id']);
            }
            else{
                return[
                    'title' => 'Northampton News - User Comments',
                    'sidebar' => '',
                    'content' => '',
                    'templateName' => '../publicTemplate/viewArticle.html.php',
                    'templateVars' => []       ];
            }
        }
        public function logout(){
            unset($_SESSION['userloggedin']);
            return[
                'title' => 'Northampton News - User Logout',
                'sidebar' => '',
                'content' => '',
                'templateName' => '../adminTemplate/success.html.php',
                'templateVars' => ['message' => 'You are now logged out',
                                    'homeLink' => 'public/home']       ];
            }

        public function author(){
            $author = $this->staffTable->findBy('id', $_GET['id'])[0]??null;
            $articles = $this->articleTable->findBy('staff_id', $author['id']); 
            $sidebar = $this->getSidebar();
            // var_dump($author['name']);
            return[
                'title' => 'Northampton News - Author',
                'sidebar' => $sidebar,
                'content' => '',
                'templateName' => '../publicTemplate/article-list.html.php',
                'templateVars' => ['articles' => $articles]       ];
        }

}