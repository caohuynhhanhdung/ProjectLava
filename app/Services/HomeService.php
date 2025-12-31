<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;
use App\Models\Todo;
use App\Models\Idea;

class HomeService
{
    /**
     * 1. Lấy dữ liệu thống kê số lượng
     */
    public function getCounts($userId)
    {
        $projectCount = Project::where('user_id', $userId)->count();

        $taskCount = Task::whereHas('project', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();

        $todoCount = Todo::where('user_id', $userId)->count();

        $ideaCount = Idea::where('user_id', $userId)->count();

        return [
            'projectCount' => $projectCount,
            'taskCount'    => $taskCount,
            'todoCount'    => $todoCount,
            'ideaCount'    => $ideaCount,
        ];
    }

    public function getCompletedCount($userId)
    {
        $completedProjects = Project::where('user_id', $userId)
            ->where('status', 'done')
            ->count();

        $completedTasks = Task::whereHas('project', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
            ->where('status', 'done')
            ->count();

        $completedTodos = Todo::where('user_id', $userId)
            ->where('status', 'done')
            ->count();

        return [
            'completedProjects' => $completedProjects,
            'completedTasks' => $completedTasks,
            'completedTodos' => $completedTodos
        ];
    }


    /**
     * 2. Lấy danh sách gần đây
     */
    public function getRecentItems($userId)
    {
        $recentProjects = Project::where('user_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        $recentTasks = Task::whereHas('project', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
            ->latest()
            ->take(3)
            ->get();

        $recentTodos = Todo::where('user_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        $recentIdeas = Idea::where('user_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        return [
            'recentProjects' => $recentProjects,
            'recentTasks'    => $recentTasks,
            'recentTodos'    => $recentTodos,
            'recentIdeas'    => $recentIdeas,
        ];
    }

    /**
     * 3. Lấy tiến độ hoàn thành
     */
    public function getProgress($userId)
    {
        $totalProjects = Project::where('user_id', $userId)->count();

        $completedProjects = Project::where('user_id', $userId)
            ->where('status', 'done')
            ->count();

        $projectProgress = $totalProjects > 0
            ? round(($completedProjects / $totalProjects) * 100)
            : 0;



        $totalTasks = Task::whereHas('project', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();

        $completedTasks = Task::whereHas('project', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
            ->where('status', 'done')
            ->count();

        $taskProgress = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100)
            : 0;



        $totalTodos = Todo::where('user_id', $userId)->count();

        $completedTodos = Todo::where('user_id', $userId)
            ->where('status', 'done')
            ->count();

        $todoProgress = $totalTodos > 0
            ? round(($completedTodos / $totalTodos) * 100)
            : 0;



        return [
            'projectProgress' => $projectProgress,
            'taskProgress'    => $taskProgress,
            'todoProgress' => $todoProgress,
        ];
    }
}
