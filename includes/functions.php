<?php
// Database connection helper
require_once 'config.php';
// Use $conn from config.php for database operations

// -------------------- PROJECTS CRUD --------------------

// Create Project
function create_project($data) {
    global $conn;
    $pdo = $conn;
    $sql = "INSERT INTO projects (title, slug, excerpt, description, image, technologies, status, demo_url, github_url, featured, created_at)
            VALUES (:title, :slug, :excerpt, :description, :image, :technologies, :status, :demo_url, :github_url, :featured, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title' => $data['title'],
        ':slug' => $data['slug'],
        ':excerpt' => $data['excerpt'],
        ':description' => $data['description'],
        ':image' => $data['image'],
        ':technologies' => $data['technologies'],
        ':status' => $data['status'],
        ':demo_url' => $data['demo_url'],
        ':github_url' => $data['github_url'],
        ':featured' => $data['featured'],
        ':created_at' => $data['created_at'] ?? date('Y-m-d H:i:s')
    ]);
    return $pdo->lastInsertId();
}

// Read Projects
function get_projects($limit = null, $featured = null) {
    global $conn;
    $pdo = $conn;
    $sql = "SELECT * FROM projects";
    $params = [];
    if ($featured !== null) {
        $sql .= " WHERE featured = :featured";
        $params[':featured'] = $featured;
    }
    $sql .= " ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT :limit";
        $params[':limit'] = (int)$limit;
    }
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->execute();
    return $stmt->fetchAll();
}
function get_project_by_id($id) {
    global $conn;
    $pdo = $conn;
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
function get_project_by_slug($slug) {
    global $conn;
    $pdo = $conn;
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}
function update_project($id, $data) {
    global $conn;
    $pdo = $conn;
    $sql = "UPDATE projects SET title=:title, slug=:slug, excerpt=:excerpt, description=:description, image=:image, technologies=:technologies, status=:status, demo_url=:demo_url, github_url=:github_url, featured=:featured WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $data['id'] = $id;
    $stmt->execute($data);
    return $stmt->rowCount();
}

function delete_project($id) {
    global $conn;
    $pdo = $conn;
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount();
}
function create_testimonial($data) {
    global $conn;
    $pdo = $conn;
    $sql = "INSERT INTO testimonials (client_name, client_title, content, rating, avatar, date, featured, created_at)
            VALUES (:client_name, :client_title, :content, :rating, :avatar, :date, :featured, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':client_name' => $data['client_name'],
        ':client_title' => $data['client_title'],
        ':content' => $data['content'],
        ':rating' => $data['rating'],
        ':avatar' => $data['avatar'],
        ':date' => $data['date'],
        ':featured' => $data['featured'],
        ':created_at' => $data['created_at'] ?? date('Y-m-d H:i:s')
    ]);
    return $pdo->lastInsertId();
}
// -------------------- TESTIMONIALS CRUD --------------------
function get_testimonials($limit = null, $featured = null) {
    global $conn;
    $pdo = $conn;
    $sql = "SELECT * FROM testimonials";
    $params = [];
    if ($featured !== null) {
        $sql .= " WHERE featured = :featured";
        $params[':featured'] = $featured;
    }
    $sql .= " ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT :limit";
        $params[':limit'] = (int)$limit;
    }
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->execute();
    return $stmt->fetchAll();
}
function get_testimonial_by_id($id) {
    global $conn;
    $pdo = $conn;
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function update_testimonial($id, $data) {
    global $conn;
    $pdo = $conn;
    $sql = "UPDATE testimonials SET client_name=:client_name, client_title=:client_title, content=:content, rating=:rating, avatar=:avatar, date=:date, featured=:featured WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $data['id'] = $id;
    $stmt->execute($data);
    return $stmt->rowCount();
}
// Delete Testimonial
function delete_testimonial($id) {
    global $conn;
    $pdo = $conn;
    $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount();
}
// -------------------- MESSAGES CRUD --------------------
class Message {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function createMessage($data) {
        $query = "INSERT INTO messages 
                 (name, email, subject, message, ip_address) 
                 VALUES (:name, :email, :subject, :message, :ip_address)";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }
    
    public function getMessages($status = null, $limit = null) {
        $query = "SELECT * FROM messages";
        $params = [];
        
        if ($status) {
            $query .= " WHERE status = :status";
            $params['status'] = $status;
        }
        
        $query .= " ORDER BY created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT :limit";
            $params['limit'] = (int)$limit;
        }
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getMessageById($id) {
        $query = "SELECT * FROM messages WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function updateMessageStatus($id, $status) {
        $query = "UPDATE messages SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function deleteMessage($id) {
        $query = "DELETE FROM messages WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function getUnreadCount() {
        $query = "SELECT COUNT(*) as count FROM messages WHERE status = 'unread'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'];
    }
}
/* 
function create_message($data) {
    global $conn;
    $pdo = $conn;
    $sql = "INSERT INTO messages (name, email, subject, message, ip_address, created_at)
            VALUES (:name, :email, :subject, :message, :ip_address, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $data['name'],
        ':email' => $data['email'],
        ':subject' => $data['subject'],
        ':message' => $data['message'],
        ':ip_address' => $data['ip_address'],
        ':created_at' => $data['created_at'] ?? date('Y-m-d H:i:s')
    ]);
    return $pdo->lastInsertId();
}
function get_messages($limit = null) {
    global $conn;
    $pdo = $conn;
    $sql = "SELECT * FROM messages ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT ?";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $stmt = $pdo->query($sql);
    }
    return $stmt->fetchAll();
}
function get_message_by_id($id) {
    global $conn;
    $pdo = $conn;
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
   
function update_message($id, $data) {
    global $conn;
    $pdo = $conn;
    $sql = "UPDATE messages SET name=:name, email=:email, subject=:subject, message=:message, ip_address=:ip_address WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $data['id'] = $id;
    $stmt->execute($data);
    return $stmt->rowCount();
}
function delete_message($id)
{
    global $conn;
    $pdo = $conn;
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount();
} */
// -------------------- About CRUD --------------------
class About {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // -------------------- Main About CRUD --------------------
    public function getAboutData() {
        $query = "SELECT * FROM about_us LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function updateAboutData($data) {
        $query = "UPDATE about_us SET 
                 section_title = :section_title,
                 section_subtitle = :section_subtitle,
                 intro_paragraph = :intro_paragraph,
                 secondary_paragraph = :secondary_paragraph,
                 skills_title = :skills_title,
                 tools_title = :tools_title,
                 cta_button_text = :cta_button_text,
                 avatar_image = :avatar_image
                 WHERE id = 1";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }
    
    // -------------------- Skills CRUD --------------------
    public function getSkills() {
        $query = "SELECT * FROM about_skills WHERE about_id = 1 ORDER BY id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getSkillById($id) {
        $query = "SELECT * FROM about_skills WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function createSkill($data) {
        $query = "INSERT INTO about_skills (about_id, skill_name, skill_icon, icon_color) 
                 VALUES (1, :skill_name, :skill_icon, :icon_color)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }
    
    public function updateSkill($id, $data) {
        $query = "UPDATE about_skills SET 
                 skill_name = :skill_name,
                 skill_icon = :skill_icon,
                 icon_color = :icon_color
                 WHERE id = :id";
        
        $data['id'] = $id;
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }
    
    public function deleteSkill($id) {
        $query = "DELETE FROM about_skills WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // -------------------- Tools CRUD --------------------
    public function getTools() {
        $query = "SELECT * FROM about_tools WHERE about_id = 1 ORDER BY id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getToolById($id) {
        $query = "SELECT * FROM about_tools WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function createTool($data) {
        $query = "INSERT INTO about_tools (about_id, tool_name, tool_icon, icon_color) 
                 VALUES (1, :tool_name, :tool_icon, :icon_color)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }
    
    public function updateTool($id, $data) {
        $query = "UPDATE about_tools SET 
                 tool_name = :tool_name,
                 tool_icon = :tool_icon,
                 icon_color = :icon_color
                 WHERE id = :id";
        
        $data['id'] = $id;
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }
    
    public function deleteTool($id) {
        $query = "DELETE FROM about_tools WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // -------------------- Experience CRUD --------------------
    public function getExperience() {
        $query = "SELECT * FROM about_experience WHERE about_id = 1 ORDER BY display_order";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getExperienceById($id) {
        $query = "SELECT * FROM about_experience WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function createExperience($data) {
        $query = "INSERT INTO about_experience 
                 (about_id, position, company, period, description, icon, icon_color, border_color, display_order) 
                 VALUES (1, :position, :company, :period, :description, :icon, :icon_color, :border_color, :display_order)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }
    
    public function updateExperience($id, $data) {
        $query = "UPDATE about_experience SET 
                 position = :position,
                 company = :company,
                 period = :period,
                 description = :description,
                 icon = :icon,
                 icon_color = :icon_color,
                 border_color = :border_color,
                 display_order = :display_order
                 WHERE id = :id";
        
        $data['id'] = $id;
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }
    
    public function deleteExperience($id) {
        $query = "DELETE FROM about_experience WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
