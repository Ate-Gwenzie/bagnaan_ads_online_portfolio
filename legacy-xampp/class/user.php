<?php
class User {
    private $conn;
    private $table = "persona";
    private $columnMeta = [];
    private $activeFields = [];

    private static $fields = [
        'first_name', 'middle_initial', 'last_name', 'course', 'year', 'school',
        'email', 'linkedin', 'github', 'contact_number', 'street_name', 'barangay',
        'city', 'provincial_address', 'zip_code', 'objective', 'sex', 'profile_picture'
    ];

    private static $personaCategoryFields = [
        'personal' => [
            'first_name', 'middle_initial', 'last_name', 'course', 'year', 'school',
            'email', 'linkedin', 'github', 'contact_number', 'street_name', 'barangay',
            'city', 'provincial_address', 'zip_code', 'sex'
        ],
        'objective' => ['objective'],
        'profile_picture' => ['profile_picture']
    ];

    private static $tableCategories = [
        'education' => [
            'table' => 'education',
            'pk' => 'educ_id',
            'fields' => ['course', 'school', 'year_start', 'year_end', 'type'],
            'required' => ['school', 'year_start', 'year_end', 'type'],
            'int_fields' => ['year_start', 'year_end'],
            'aliases' => []
        ],
        'projects' => [
            'table' => 'projects',
            'pk' => 'proj_id',
            'fields' => ['project_name', 'year_started', 'year_ended', 'description', 'achievement'],
            'required' => ['project_name', 'year_started', 'year_ended', 'description'],
            'int_fields' => ['year_started', 'year_ended'],
            'aliases' => ['name' => 'project_name', 'year_start' => 'year_started', 'year_end' => 'year_ended']
        ],
        'skills' => [
            'table' => 'skills',
            'pk' => 'skill_id',
            'fields' => ['skill_name', 'proficientcy'],
            'required' => ['skill_name', 'proficientcy'],
            'int_fields' => [],
            'aliases' => ['proficiency' => 'proficientcy', 'name' => 'skill_name']
        ],
        'databases' => [
            'table' => 'databases',
            'pk' => 'data_id',
            'fields' => ['data_name'],
            'required' => ['data_name'],
            'int_fields' => [],
            'aliases' => ['name' => 'data_name', 'database_name' => 'data_name']
        ],
        'tools' => [
            'table' => 'tools',
            'pk' => 'tools_id',
            'fields' => ['tools_name'],
            'required' => ['tools_name'],
            'int_fields' => [],
            'aliases' => ['tool_name' => 'tools_name', 'name' => 'tools_name']
        ],
        'methods' => [
            'table' => 'methods',
            'pk' => 'method_id',
            'fields' => ['method_name'],
            'required' => ['method_name'],
            'int_fields' => [],
            'aliases' => ['methodology' => 'method_name', 'name' => 'method_name']
        ],
        'technologies' => [
            'table' => 'technologies',
            'pk' => 'tech_id',
            'fields' => ['tech_name'],
            'required' => ['tech_name'],
            'int_fields' => [],
            'aliases' => ['technology_name' => 'tech_name', 'name' => 'tech_name']
        ],
        'activities' => [
            'table' => 'activities',
            'pk' => 'act_id',
            'fields' => ['act_name', 'position', 'year', 'description'],
            'required' => ['act_name', 'position', 'year', 'description'],
            'int_fields' => ['year'],
            'aliases' => ['activity_name' => 'act_name', 'name' => 'act_name']
        ],
        'coursework' => [
            'table' => 'coursework',
            'pk' => 'cw_id',
            'fields' => ['coursework_name'],
            'required' => ['coursework_name'],
            'int_fields' => [],
            'aliases' => ['name' => 'coursework_name', 'title' => 'coursework_name']
        ],
        'certifications' => [
            'table' => 'certifications',
            'pk' => 'cert_id',
            'fields' => ['cert_title', 'issuer', 'year'],
            'required' => ['cert_title', 'issuer', 'year'],
            'int_fields' => ['year'],
            'aliases' => ['title' => 'cert_title', 'name' => 'cert_title']
        ],
        'competencies' => [
            'table' => 'competencies',
            'pk' => 'comp_id',
            'fields' => ['group_name', 'items'],
            'required' => ['group_name', 'items'],
            'int_fields' => [],
            'aliases' => ['category' => 'group_name', 'name' => 'group_name', 'values' => 'items']
        ],
        'spoken_languages' => [
            'table' => 'spoken_languages',
            'pk' => 'lang_id',
            'fields' => ['language_name', 'proficiency'],
            'required' => ['language_name', 'proficiency'],
            'int_fields' => [],
            'aliases' => ['language' => 'language_name', 'name' => 'language_name', 'level' => 'proficiency']
        ],
        'portfolio_references' => [
            'table' => 'portfolio_references',
            'pk' => 'ref_id',
            'fields' => ['name', 'position', 'institution', 'email', 'contact_number'],
            'required' => ['name', 'position', 'institution'],
            'int_fields' => [],
            'aliases' => ['role' => 'position', 'school' => 'institution', 'phone' => 'contact_number']
        ]
    ];

    private static $categoryAliases = [
        'personal_information' => 'personal',
        'personal_info' => 'personal',
        'professional_objective' => 'objective',
        'profile_photo' => 'profile_picture',
        'photo' => 'profile_picture',
        'project' => 'projects',
        'academic_projects' => 'projects',
        'technical_projects' => 'projects',
        'skill' => 'skills',
        'database' => 'databases',
        'tool' => 'tools',
        'method' => 'methods',
        'methodologies' => 'methods',
        'methodology' => 'methods',
        'technology' => 'technologies',
        'tech' => 'technologies',
        'activity' => 'activities',
        'leadership' => 'activities',
        'leadership_activities' => 'activities',
        'leadership_and_activities' => 'activities',
        'extracurricular' => 'activities',
        'relevant_coursework' => 'coursework',
        'certification' => 'certifications',
        'certifications_training' => 'certifications',
        'core_competencies' => 'competencies',
        'competency' => 'competencies',
        'languages' => 'spoken_languages',
        'language' => 'spoken_languages',
        'references' => 'portfolio_references',
        'reference' => 'portfolio_references'
    ];

    public function __construct($db) {
        $this->conn = $db;
        $this->ensureSchema();
    }

    public static function getFields() {
        return self::$fields;
    }

    public static function getTableCategories() {
        return array_keys(self::$tableCategories);
    }

    public static function isTableCategory($categoryKey) {
        return isset(self::$tableCategories[$categoryKey]);
    }

    public static function getTableCategoryConfig($categoryKey) {
        return self::$tableCategories[$categoryKey] ?? null;
    }

    public static function resolveCategory($category) {
        if ($category === null) {
            return null;
        }
        $normalized = strtolower(trim((string) $category));
        $normalized = str_replace([' ', '-', '&'], ['_', '_', 'and'], $normalized);
        $normalized = preg_replace('/_+/', '_', $normalized);
        if (isset(self::$personaCategoryFields[$normalized]) || isset(self::$tableCategories[$normalized])) {
            return $normalized;
        }
        return self::$categoryAliases[$normalized] ?? null;
    }

    public static function getFieldsForCategory($category) {
        $resolved = self::resolveCategory($category);
        if (!$resolved) {
            return null;
        }
        if (isset(self::$personaCategoryFields[$resolved])) {
            return self::$personaCategoryFields[$resolved];
        }
        return self::$tableCategories[$resolved]['fields'] ?? null;
    }

    private function loadColumnMeta() {
        $stmt = $this->conn->query("SHOW COLUMNS FROM `" . $this->table . "`");
        $meta = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $meta[$row['Field']] = $row;
        }
        $this->columnMeta = $meta;
        $this->activeFields = array_values(array_filter(self::$fields, function ($field) use ($meta) {
            return isset($meta[$field]);
        }));
    }

    private function ensureSchema() {
        try {
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `" . $this->table . "` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `first_name` VARCHAR(255) NOT NULL DEFAULT '',
                    `middle_initial` VARCHAR(5) NOT NULL DEFAULT '',
                    `last_name` VARCHAR(50) NOT NULL DEFAULT '',
                    `course` VARCHAR(100) NOT NULL DEFAULT '',
                    `year` INT NOT NULL DEFAULT 1,
                    `school` VARCHAR(500) NOT NULL DEFAULT '',
                    `email` VARCHAR(255) NOT NULL DEFAULT '',
                    `linkedin` VARCHAR(255) NOT NULL DEFAULT '',
                    `github` VARCHAR(255) NOT NULL DEFAULT '',
                    `contact_number` VARCHAR(50) NOT NULL DEFAULT '',
                    `street_name` VARCHAR(50) NOT NULL DEFAULT '',
                    `barangay` VARCHAR(50) NOT NULL DEFAULT '',
                    `city` VARCHAR(50) NOT NULL DEFAULT '',
                    `provincial_address` VARCHAR(255) NOT NULL DEFAULT '',
                    `zip_code` INT NOT NULL DEFAULT 0,
                    `objective` VARCHAR(1000) NOT NULL DEFAULT '',
                    `sex` ENUM('Male','Female') NOT NULL DEFAULT 'Female',
                    `profile_picture` VARCHAR(255) NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );

            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `education` (
                    `educ_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `course` VARCHAR(255) NULL,
                    `school` VARCHAR(255) NOT NULL,
                    `year_start` INT NOT NULL,
                    `year_end` INT NOT NULL,
                    `type` ENUM('primary','secondary','senior','tertiary') NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `projects` (
                    `proj_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `project_name` VARCHAR(255) NOT NULL,
                    `year_started` INT NOT NULL,
                    `year_ended` INT NOT NULL,
                    `description` VARCHAR(500) NOT NULL,
                    `achievement` VARCHAR(500) NOT NULL DEFAULT ''
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `skills` (
                    `skill_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `skill_name` VARCHAR(255) NOT NULL,
                    `proficientcy` ENUM('beginner','Intermediate','experienced') NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `databases` (
                    `data_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `data_name` VARCHAR(255) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `tools` (
                    `tools_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `tools_name` VARCHAR(255) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `methods` (
                    `method_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `method_name` VARCHAR(255) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `technologies` (
                    `tech_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `tech_name` VARCHAR(255) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `activities` (
                    `act_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `act_name` VARCHAR(255) NOT NULL,
                    `position` VARCHAR(255) NOT NULL,
                    `year` INT NOT NULL,
                    `description` VARCHAR(255) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `coursework` (
                    `cw_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `coursework_name` VARCHAR(255) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `certifications` (
                    `cert_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `cert_title` VARCHAR(255) NOT NULL,
                    `issuer` VARCHAR(255) NOT NULL,
                    `year` INT NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `competencies` (
                    `comp_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `group_name` VARCHAR(100) NOT NULL,
                    `items` VARCHAR(500) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `spoken_languages` (
                    `lang_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `language_name` VARCHAR(100) NOT NULL,
                    `proficiency` VARCHAR(100) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `portfolio_references` (
                    `ref_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `name` VARCHAR(255) NOT NULL,
                    `position` VARCHAR(255) NOT NULL,
                    `institution` VARCHAR(255) NOT NULL,
                    `email` VARCHAR(255) NOT NULL DEFAULT '',
                    `contact_number` VARCHAR(100) NOT NULL DEFAULT ''
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );

            $this->loadColumnMeta();
            if (!isset($this->columnMeta['profile_picture'])) {
                try {
                    $this->conn->exec("ALTER TABLE `" . $this->table . "` ADD COLUMN `profile_picture` VARCHAR(255) NULL");
                    $this->loadColumnMeta();
                } catch (Throwable $ignored) {
                }
            }
        } catch (Throwable $ignored) {
            $this->activeFields = self::$fields;
        }
    }

    private function selectFields() {
        return implode(', ', array_map(function ($field) {
            return '`' . $field . '`';
        }, $this->activeFields));
    }

    private function normalizeValue($column, $value) {
        if ($value === null) {
            $value = '';
        }
        $trimmed = trim((string) $value);
        if ($column === 'sex' && $trimmed !== '') {
            $lower = strtolower($trimmed);
            if ($lower === 'male') return 'Male';
            if ($lower === 'female') return 'Female';
            throw new InvalidArgumentException('Gender must be Male or Female.');
        }

        $meta = $this->columnMeta[$column] ?? null;
        if ($meta && preg_match('/\bint\b/i', $meta['Type'])) {
            if ($trimmed === '') {
                return ($meta['Null'] ?? 'NO') === 'YES' ? null : 0;
            }
            return (int) $trimmed;
        }
        if ($column === 'profile_picture' && $trimmed === '') {
            return null;
        }
        return $trimmed;
    }

    private function normalizeRow($row) {
        if (!$row) {
            return $row;
        }
        foreach (self::$fields as $field) {
            if (!array_key_exists($field, $row) || $row[$field] === null) {
                $row[$field] = '';
            }
        }
        return $row;
    }

    private function normalizeCategoryValue($categoryKey, $field, $value) {
        $config = self::$tableCategories[$categoryKey];
        $trimmed = trim((string) ($value ?? ''));

        if (in_array($field, $config['int_fields'], true)) {
            if ($trimmed === '') {
                return 0;
            }
            return (int) $trimmed;
        }

        if ($categoryKey === 'skills' && $field === 'proficientcy') {
            $map = [
                'beginner' => 'beginner',
                'intermediate' => 'Intermediate',
                'experienced' => 'experienced'
            ];
            $key = strtolower($trimmed);
            if (!isset($map[$key])) {
                throw new InvalidArgumentException('Proficiency must be beginner, Intermediate, or experienced.');
            }
            return $map[$key];
        }

        if ($categoryKey === 'education' && $field === 'type') {
            $allowed = ['primary', 'secondary', 'senior', 'tertiary'];
            $key = strtolower($trimmed);
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Education type must be primary, secondary, senior, or tertiary.');
            }
            return $key;
        }

        if ($categoryKey === 'education' && $field === 'course' && $trimmed === '') {
            return null;
        }

        return $trimmed;
    }

    public function extractCategoryInput($categoryKey, array $rawInput) {
        $config = self::$tableCategories[$categoryKey];
        foreach ($config['aliases'] as $alias => $target) {
            if (array_key_exists($alias, $rawInput) && !array_key_exists($target, $rawInput)) {
                $rawInput[$target] = $rawInput[$alias];
            }
        }

        $extracted = [];
        foreach ($config['fields'] as $field) {
            if (array_key_exists($field, $rawInput)) {
                $extracted[$field] = $this->normalizeCategoryValue($categoryKey, $field, $rawInput[$field]);
            }
        }
        return $extracted;
    }

    public function getCategoryItems($categoryKey) {
        $config = self::$tableCategories[$categoryKey];
        $stmt = $this->conn->prepare("SELECT * FROM `" . $config['table'] . "` ORDER BY `" . $config['pk'] . "` ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoryItemById($categoryKey, $itemId) {
        $config = self::$tableCategories[$categoryKey];
        $stmt = $this->conn->prepare("SELECT * FROM `" . $config['table'] . "` WHERE `" . $config['pk'] . "` = ?");
        $stmt->execute([$itemId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addCategoryItem($categoryKey, array $rawInput) {
        $config = self::$tableCategories[$categoryKey];
        $data = $this->extractCategoryInput($categoryKey, $rawInput);

        foreach ($config['required'] as $reqField) {
            if (!array_key_exists($reqField, $data) || $data[$reqField] === '' || $data[$reqField] === null) {
                throw new InvalidArgumentException("Field '$reqField' is required for $categoryKey.");
            }
            if (in_array($reqField, $config['int_fields'], true) && (int) $data[$reqField] <= 0) {
                throw new InvalidArgumentException("Field '$reqField' must be a valid year.");
            }
        }

        foreach ($config['fields'] as $field) {
            if (!array_key_exists($field, $data)) {
                $data[$field] = ($categoryKey === 'education' && $field === 'course') ? null : '';
            }
        }

        $columns = implode(', ', array_map(function ($col) {
            return '`' . $col . '`';
        }, $config['fields']));
        $placeholders = implode(', ', array_fill(0, count($config['fields']), '?'));
        $values = array_map(function ($col) use ($data) {
            return $data[$col];
        }, $config['fields']);

        $stmt = $this->conn->prepare("INSERT INTO `" . $config['table'] . "` (" . $columns . ") VALUES (" . $placeholders . ")");
        $stmt->execute($values);
        $newId = $this->conn->lastInsertId();
        return $this->getCategoryItemById($categoryKey, $newId);
    }

    public function updateCategoryItem($categoryKey, $itemId, array $rawInput) {
        $config = self::$tableCategories[$categoryKey];
        $existing = $this->getCategoryItemById($categoryKey, $itemId);
        if (!$existing) {
            return null;
        }

        $incoming = $this->extractCategoryInput($categoryKey, $rawInput);
        $changed = [];
        foreach ($incoming as $field => $nextVal) {
            $currRaw = $existing[$field] ?? null;
            $currVal = ($currRaw === null && $categoryKey === 'education' && $field === 'course')
                ? null
                : $this->normalizeCategoryValue($categoryKey, $field, $currRaw);
            if ($currVal !== $nextVal) {
                if (in_array($field, $config['required'], true) && ($nextVal === '' || $nextVal === null)) {
                    throw new InvalidArgumentException("Field '$field' cannot be empty.");
                }
                if (in_array($field, $config['int_fields'], true) && (int) $nextVal <= 0) {
                    throw new InvalidArgumentException("Field '$field' must be a valid year.");
                }
                $changed[$field] = $nextVal;
            }
        }

        if (empty($changed)) {
            return ['item' => $existing, 'changed_fields' => []];
        }

        $assignments = implode(', ', array_map(function ($col) {
            return '`' . $col . '` = ?';
        }, array_keys($changed)));
        $values = array_values($changed);
        $values[] = $itemId;

        $stmt = $this->conn->prepare(
            "UPDATE `" . $config['table'] . "` SET " . $assignments . " WHERE `" . $config['pk'] . "` = ?"
        );
        $stmt->execute($values);

        return [
            'item' => $this->getCategoryItemById($categoryKey, $itemId),
            'changed_fields' => array_keys($changed)
        ];
    }

    public function deleteCategoryItem($categoryKey, $itemId) {
        $config = self::$tableCategories[$categoryKey];
        $stmt = $this->conn->prepare("DELETE FROM `" . $config['table'] . "` WHERE `" . $config['pk'] . "` = ?");
        $stmt->execute([$itemId]);
        return $stmt->rowCount() > 0;
    }

    public function getAllCategoriesData() {
        $result = [];
        foreach (array_keys(self::$tableCategories) as $categoryKey) {
            $result[$categoryKey] = $this->getCategoryItems($categoryKey);
        }
        return $result;
    }

    public function getAllUsers() {
        $query = "SELECT id, " . $this->selectFields() . " FROM `" . $this->table . "`";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return array_map([$this, 'normalizeRow'], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function getPrimaryUser() {
        $query = "SELECT id, " . $this->selectFields() . " FROM `" . $this->table . "` ORDER BY id ASC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $this->normalizeRow($stmt->fetch(PDO::FETCH_ASSOC));
    }

    public function getUserById($id) {
        $query = "SELECT id, " . $this->selectFields() . " FROM `" . $this->table . "` WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $this->normalizeRow($stmt->fetch(PDO::FETCH_ASSOC));
    }

    public function addUser(array $data) {
        $columns = implode(', ', array_map(function ($column) {
            return '`' . $column . '`';
        }, $this->activeFields));
        $placeholders = implode(', ', array_fill(0, count($this->activeFields), '?'));
        $values = array_map(function ($column) use ($data) {
            if ($column === 'sex' && empty($data[$column])) {
                return 'Female';
            }
            return $this->normalizeValue($column, $data[$column] ?? '');
        }, $this->activeFields);

        $query = "INSERT INTO `" . $this->table . "` (" . $columns . ") VALUES (" . $placeholders . ")";
        $stmt = $this->conn->prepare($query);
        $stmt->execute($values);
        return $this->conn->lastInsertId();
    }

    public function updateChangedFields($id, array $existing, array $incoming) {
        $changed = [];
        foreach ($incoming as $field => $rawValue) {
            if (!in_array($field, $this->activeFields, true)) {
                continue;
            }
            $currentNormalized = $this->normalizeValue($field, $existing[$field] ?? '');
            $incomingNormalized = $this->normalizeValue($field, $rawValue);
            if ($currentNormalized !== $incomingNormalized) {
                $changed[$field] = $incomingNormalized;
            }
        }

        if (empty($changed)) {
            return [];
        }

        $assignments = implode(', ', array_map(function ($column) {
            return '`' . $column . '` = ?';
        }, array_keys($changed)));
        $values = array_values($changed);
        $values[] = $id;

        $query = "UPDATE `" . $this->table . "` SET " . $assignments . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute($values);

        return array_keys($changed);
    }

    public function updateUser($id, array $data) {
        $existing = $this->getUserById($id);
        if ($existing) {
            $this->updateChangedFields($id, $existing, $data);
            return true;
        }

        $assignments = implode(', ', array_map(function ($column) {
            return '`' . $column . '` = ?';
        }, $this->activeFields));
        $values = array_map(function ($column) use ($data) {
            return $this->normalizeValue($column, $data[$column] ?? '');
        }, $this->activeFields);
        $values[] = $id;

        $query = "UPDATE `" . $this->table . "` SET " . $assignments . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($values);
    }

    public function deleteUser($id) {
        $query = "DELETE FROM `" . $this->table . "` WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    public function getAllPersona() { return $this->getAllUsers(); }
    public function getEmployeeById($id) { return $this->getUserById($id); }
    public function addEmployee(array $data) { return $this->addUser($data); }
    public function updateEmployee($id, array $data) { return $this->updateUser($id, $data); }
    public function deleteEmployee($id) { return $this->deleteUser($id); }
}
?>