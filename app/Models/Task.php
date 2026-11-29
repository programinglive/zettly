<?php

namespace App\Models;

/**
 * @zettly-code ZC-ZETTY-SCHEMA-SPLIT-TASK-001
 * @purpose Canonical Task model for the renamed tasks table.
 * @invariant Tasks and Notes are separated at the schema level; legacy Todo remains a compatibility model.
 */
class Task extends Todo
{
    //
}
