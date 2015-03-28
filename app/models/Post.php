<?php

require_once __DIR__.'/../db.php';

/*=============================================
Modelo de entradas del blog
=============================================*/

class Post{

	public static function all(){

		return DB::pdo()->query(
			"SELECT p.*, u.name AS author_name
			 FROM posts p
			 INNER JOIN users u ON u.id = p.user_id
			 ORDER BY p.created_at DESC"
		)->fetchAll();

	}

	public static function count(){

		return (int) DB::pdo()->query("SELECT COUNT(*) FROM posts")->fetchColumn();

	}

	public static function page($page, $perPage = 5){

		$offset = ($page - 1) * $perPage;

		$stmt = DB::pdo()->prepare(
			"SELECT p.*, u.name AS author_name
			 FROM posts p
			 INNER JOIN users u ON u.id = p.user_id
			 ORDER BY p.created_at DESC
			 LIMIT :limit OFFSET :offset"
		);
		$stmt->bindValue('limit', (int) $perPage, PDO::PARAM_INT);
		$stmt->bindValue('offset', (int) $offset, PDO::PARAM_INT);
		$stmt->execute();

		return $stmt->fetchAll();

	}

	public static function find($id){

		$stmt = DB::pdo()->prepare(
			"SELECT p.*, u.name AS author_name
			 FROM posts p
			 INNER JOIN users u ON u.id = p.user_id
			 WHERE p.id = :id"
		);
		$stmt->execute(array('id' => $id));

		return $stmt->fetch();

	}

	public static function create($data, $userId){

		$stmt = DB::pdo()->prepare(
			"INSERT INTO posts (user_id, title, slug, body)
			 VALUES (:user_id, :title, :slug, :body)"
		);

		$stmt->execute(array(
			'user_id' => $userId,
			'title' => trim($data['title']),
			'slug' => slugify($data['title']),
			'body' => trim($data['body'])
		));

		return DB::pdo()->lastInsertId();

	}

	public static function update($id, $data){

		$stmt = DB::pdo()->prepare(
			"UPDATE posts SET title = :title, slug = :slug, body = :body WHERE id = :id"
		);

		$stmt->execute(array(
			'title' => trim($data['title']),
			'slug' => slugify($data['title']),
			'body' => trim($data['body']),
			'id' => $id
		));

	}

	public static function delete($id){

		$stmt = DB::pdo()->prepare("DELETE FROM posts WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->rowCount() > 0;

	}

}
