<?php

class Todo
{
    private $databaseConnection;
    private $tableName = 'todos';

    public function __construct(PDO $databaseConnection)
    {
        $this->databaseConnection = $databaseConnection;
    }

    public function getAllTodos()
    {
        $sqlQuery = "SELECT * FROM " . $this->tableName . " ORDER BY created_at DESC";
        $preparedStatement = $this->databaseConnection->prepare($sqlQuery);
        $preparedStatement->execute();
        return $preparedStatement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTodoById($todoId)
    {
        $sqlQuery = "SELECT * FROM " . $this->tableName . " WHERE id = :id";
        $preparedStatement = $this->databaseConnection->prepare($sqlQuery);
        $preparedStatement->bindParam(':id', $todoId, PDO::PARAM_INT);
        $preparedStatement->execute();
        return $preparedStatement->fetch(PDO::FETCH_ASSOC);
    }

    public function createTodo($todoTitle, $todoDescription = '')
    {
        $sqlQuery = "INSERT INTO " . $this->tableName . " (title, description, completed, created_at) 
                  VALUES (:title, :description, 0, NOW())";
        $preparedStatement = $this->databaseConnection->prepare($sqlQuery);

        $preparedStatement->bindParam(':title', $todoTitle, PDO::PARAM_STR);
        $preparedStatement->bindParam(':description', $todoDescription, PDO::PARAM_STR);

        return $preparedStatement->execute();
    }

    public function updateTodo($todoId, $todoTitle, $todoDescription = '')
    {
        $sqlQuery = "UPDATE " . $this->tableName . " 
                  SET title = :title, description = :description, updated_at = NOW()
                  WHERE id = :id";
        $preparedStatement = $this->databaseConnection->prepare($sqlQuery);

        $preparedStatement->bindParam(':id', $todoId, PDO::PARAM_INT);
        $preparedStatement->bindParam(':title', $todoTitle, PDO::PARAM_STR);
        $preparedStatement->bindParam(':description', $todoDescription, PDO::PARAM_STR);

        return $preparedStatement->execute();
    }

    public function deleteTodo($todoId)
    {
        $sqlQuery = "DELETE FROM " . $this->tableName . " WHERE id = :id";
        $preparedStatement = $this->databaseConnection->prepare($sqlQuery);
        $preparedStatement->bindParam(':id', $todoId, PDO::PARAM_INT);

        return $preparedStatement->execute();
    }

    public function toggleTodoCompletion($todoId, $isCompleted)
    {
        $sqlQuery = "UPDATE " . $this->tableName . " 
                  SET completed = :completed, updated_at = NOW()
                  WHERE id = :id";
        $preparedStatement = $this->databaseConnection->prepare($sqlQuery);

        $preparedStatement->bindParam(':id', $todoId, PDO::PARAM_INT);
        $preparedStatement->bindParam(':completed', $isCompleted, PDO::PARAM_BOOL);

        return $preparedStatement->execute();
    }

    public function getCompletedTodoCount()
    {
        $sqlQuery = "SELECT COUNT(*) as count FROM " . $this->tableName . " WHERE completed = 1";
        $preparedStatement = $this->databaseConnection->prepare($sqlQuery);
        $preparedStatement->execute();
        $countResult = $preparedStatement->fetch(PDO::FETCH_ASSOC);
        return $countResult['count'];
    }

    public function getTotalTodoCount()
    {
        $sqlQuery = "SELECT COUNT(*) as count FROM " . $this->tableName;
        $preparedStatement = $this->databaseConnection->prepare($sqlQuery);
        $preparedStatement->execute();
        $countResult = $preparedStatement->fetch(PDO::FETCH_ASSOC);
        return $countResult['count'];
    }
}
