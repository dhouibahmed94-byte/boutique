<?php
class Category extends Model
{
    public function tous(): array
    {
        return $this->db->query('SELECT id, nom, slug FROM categories ORDER BY nom')->fetchAll();
    }
}