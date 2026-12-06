import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { Plus, Target, TrendingUp, Calendar, Check, CheckCircle, Circle, Flame, Award, BarChart3, Edit, Heart, Rocket, Star } from 'lucide-react';

import AppLayout from '../../Layouts/AppLayout';
import { Button } from '../../Components/ui/button';

/**
 * @zettly-code ZC-ZETTY-HABITS-COMPACT-001
 *
 * @purpose Align the Habits workspace with the compact Notion-style ZET-UI-001/002 scale used by the other Zettly pages.
 *
 * @bug-fix Playwright audit 2026-12-06: /habits rendered a 24px hero heading, 20px subtitle, oversized pill radii and 48-96px vertical gaps while every other workspace page used 18px headings and 16px gutters.
 *
 * @root-cause The page was styled as a standalone marketing hero instead of an authenticated workspace page, so it inherited oversized typography, radii and spacing that break the uniform scale.
 *
 * @fix Use the fluid w-full px-4 sm:px-6 py-4 wrapper, text-lg headings and text-xs metadata, rounded-md/rounded-lg surfaces, 44px primary actions, and compact p-3/mb-4 spacing. Keep the existing 44px descendant touch-target rule intact.
 *
 * @tests resources/js/__tests__/habitsPage.test.js
 */
const HabitsIndex = ({ habits, currentOrganization }) => {
    const [selectedDate, setSelectedDate] = useState(new Date().toISOString().split('T')[0]);

    const handleToggleHabit = (habitId, currentCount) => {
        const newCount = currentCount > 0 ? 0 : 1;

        router.post(
            route('habits.toggle', habitId),
            { count: newCount },
            {
                preserveScroll: true,
                onSuccess: () => {
                    // Habit toggled successfully
                },
                onError: (errors) => {
                    console.error('Error toggling habit:', errors);
                }
            }
        );
    };

    const getCompletionRate = (habit) => {
        const recentEntries = habit.entries?.slice(-30) || [];
        if (recentEntries.length === 0) return 0;

        const completedDays = recentEntries.filter(entry =>
            entry.count >= habit.target_frequency
        ).length;

        return Math.round((completedDays / 30) * 100);
    };

    // Calculate overall stats
    const totalHabits = habits.length;
    const completedToday = habits.filter(h => h.today_target_met).length;
    const todayCompletionRate = totalHabits > 0 ? Math.round((completedToday / totalHabits) * 100) : 0;
    const totalStreak = habits.reduce((sum, h) => sum + (h.streak?.current_streak || 0), 0);
    const longestStreak = Math.max(...habits.map(h => h.streak?.current_streak || 0), 0);

    const getIconDisplay = (iconName) => {
        const icons = {
            circle: Circle,
            star: Star,
            heart: Heart,
            check: Check,
            target: Target,
        };
        return icons[iconName] || Circle;
    };

    return (
        <AppLayout title="Habits">
            <Head title="Habits" />
            <div className="w-full px-4 sm:px-6 py-4 space-y-4 [&_a]:min-h-[44px] [&_button]:min-h-[44px]">
                {/* Header */}
                <div className="flex flex-col md:flex-row md:items-end md:justify-between gap-3 border-b border-gray-200 dark:border-slate-800 pb-3">
                    <div className="flex-1 min-w-0">
                        <h1 className="text-lg font-semibold text-gray-900 dark:text-white tracking-tight">
                            Your Habits
                            {currentOrganization && (
                                <span className="ml-2 text-sm font-normal text-gray-400 dark:text-gray-500">
                                    / {currentOrganization.name}
                                </span>
                            )}
                        </h1>
                        <p className="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Build consistency and track your journey to better habits, one day at a time.
                        </p>
                    </div>
                    <div className="flex items-center gap-2">
                        <Link
                            href={route('habits.create', {
                                organization_id: currentOrganization?.id
                            })}
                        >
                            <Button className="min-h-[44px] rounded-md px-3 py-2 text-sm font-medium transition bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100">
                                <Plus className="w-4 h-4 mr-1.5" />
                                Add Habit
                            </Button>
                        </Link>
                    </div>
                </div>

                {/* Stats Cards */}
                {totalHabits > 0 && (
                    <div className="grid grid-cols-2 lg:grid-cols-4 gap-2 animate-in fade-in slide-in-from-bottom-2 duration-500 delay-100">
                        {[
                            { label: 'Total Habits', value: totalHabits, icon: Target, color: 'text-indigo-600' },
                            { label: "Today's Progress", value: `${todayCompletionRate}%`, icon: CheckCircle, color: 'text-emerald-600' },
                            { label: 'Longest Streak', value: `${longestStreak} days`, icon: Flame, color: 'text-orange-600' },
                            { label: 'Completed Today', value: `${completedToday}/${totalHabits}`, icon: Award, color: 'text-purple-600' },
                        ].map((stat, i) => (
                            <div key={i} className="bg-white dark:bg-slate-900/60 p-3 rounded-lg border border-gray-200 dark:border-slate-800">
                                <div className="flex items-center gap-2">
                                    <div className={`p-2 rounded-md bg-gray-50 dark:bg-slate-800 ${stat.color}`}>
                                        <stat.icon className="w-4 h-4" />
                                    </div>
                                    <div className="min-w-0">
                                        <p className="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-500 truncate">{stat.label}</p>
                                        <p className="text-sm font-semibold text-gray-900 dark:text-white">{stat.value}</p>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                )}

                {/* Date Selector */}
                <div className="animate-in fade-in slide-in-from-bottom-2 duration-500 delay-200">
                    <div className="flex flex-col md:flex-row md:items-center gap-3 p-3 rounded-lg bg-white border border-gray-200 dark:bg-slate-900/40 dark:border-slate-800">
                        <div className="flex items-center gap-2 flex-1">
                            <div className="p-1.5 rounded-md bg-gray-50 dark:bg-slate-800">
                                <Calendar className="w-4 h-4 text-gray-400" />
                            </div>
                            <input
                                type="date"
                                value={selectedDate}
                                onChange={(e) => setSelectedDate(e.target.value)}
                                className="bg-transparent border-none text-sm font-medium text-gray-900 dark:text-white focus:ring-0 p-0"
                            />
                        </div>
                        <div className="flex gap-2">
                            <button
                                type="button"
                                onClick={() => setSelectedDate(new Date(Date.now() - 86400000).toISOString().split('T')[0])}
                                className="min-h-[44px] px-3 py-1.5 text-xs font-medium rounded-md bg-white border border-gray-200 text-gray-500 hover:border-gray-300 hover:text-gray-900 dark:bg-slate-900 dark:border-slate-800 dark:text-gray-400 dark:hover:border-slate-700 dark:hover:text-white transition-colors"
                            >
                                Yesterday
                            </button>
                            <button
                                type="button"
                                onClick={() => setSelectedDate(new Date().toISOString().split('T')[0])}
                                className="min-h-[44px] px-3 py-1.5 text-xs font-medium rounded-md bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100 transition-colors"
                            >
                                Today
                            </button>
                        </div>
                    </div>
                </div>

                {/* Habits Grid */}
                {habits.length === 0 ? (
                    <div className="py-10 text-center animate-in fade-in slide-in-from-bottom-4 duration-1000">
                        <div className="inline-flex items-center justify-center w-12 h-12 rounded-lg bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-800 mb-3">
                            <Target className="w-5 h-5 text-gray-300 dark:text-slate-700" />
                        </div>
                        <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-1">
                            No habits yet
                        </h3>
                        <p className="text-xs text-gray-500 dark:text-gray-400 mb-4 max-w-md mx-auto">
                            Start your journey to better habits today! Ready to make a change? <Rocket className="inline h-3.5 w-3.5" aria-hidden="true" />
                        </p>
                        <Link
                            href={route('habits.create', {
                                organization_id: currentOrganization?.id
                            })}
                        >
                            <Button className="min-h-[44px] rounded-md px-3 py-2 text-sm font-medium bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100 transition-colors">
                                <Plus className="w-4 h-4 mr-1.5" />
                                Create Your First Habit
                            </Button>
                        </Link>
                    </div>
                ) : (
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 animate-in fade-in slide-in-from-bottom-4 duration-700 delay-300">
                        {habits.map((habit) => {
                            const completionRate = getCompletionRate(habit);
                            const todayProgress = Math.min((habit.today_count / habit.target_frequency) * 100, 100);

                            return (
                                <div key={habit.id} className="group">
                                    <article
                                        className="relative flex flex-col p-4 rounded-lg border bg-white border-gray-200 dark:bg-slate-900/60 dark:border-slate-800 h-full"
                                    >
                                        {/* Habit Header */}
                                        <div className="flex items-start justify-between mb-3">
                                            <div className="flex items-center gap-3 flex-1 min-w-0">
                                                <div
                                                    className="w-10 h-10 rounded-lg flex items-center justify-center shrink-0"
                                                    style={{ backgroundColor: habit.color }}
                                                >
                                                    {React.createElement(getIconDisplay(habit.icon), { className: "h-4 w-4 text-white", "aria-hidden": true })}
                                                </div>
                                                <div className="flex-1 min-w-0">
                                                    <h3 className="font-medium text-gray-900 dark:text-white text-sm truncate">
                                                        {habit.title}
                                                    </h3>
                                                    <p className="text-[10px] font-black uppercase tracking-widest text-gray-400 dark:text-slate-500 mt-1">
                                                        {habit.target_frequency}x {habit.frequency_period}
                                                    </p>
                                                </div>
                                            </div>

                                            <button
                                                onClick={() => handleToggleHabit(habit.id, habit.today_count)}
                                                className={`p-4 rounded-2xl transition-all duration-300 transform hover:scale-110 ${habit.today_target_met
                                                    ? 'bg-green-500 border-green-500 text-white shadow-lg shadow-green-500/20'
                                                    : 'bg-white border border-gray-100 text-gray-400 hover:text-gray-900 hover:border-gray-900 dark:bg-slate-800 dark:border-slate-700 dark:text-gray-500 dark:hover:text-white dark:hover:border-white'
                                                    }`}
                                            >
                                                {habit.today_target_met ? (
                                                    <CheckCircle className="w-6 h-6 animate-in zoom-in duration-300" />
                                                ) : (
                                                    <Circle className="w-6 h-6" />
                                                )}
                                            </button>
                                        </div>

                                        {/* Progress */}
                                        <div className="space-y-6 flex-1">
                                            {/* Today's Progress */}
                                            <div>
                                                <div className="flex justify-between text-[11px] font-bold uppercase tracking-widest mb-3">
                                                    <span className="text-gray-400 dark:text-slate-500">Today's Progress</span>
                                                    <span style={{ color: habit.color }}>
                                                        {habit.today_count}/{habit.target_frequency}
                                                    </span>
                                                </div>
                                                <div className="w-full bg-gray-50 dark:bg-slate-800 rounded-full h-3.5 overflow-hidden shadow-inner">
                                                    <div
                                                        className="h-full rounded-full transition-all duration-700 ease-out"
                                                        style={{
                                                            width: `${todayProgress}%`,
                                                            backgroundColor: habit.color,
                                                        }}
                                                    />
                                                </div>
                                            </div>

                                            {/* 30-Day Completion Rate */}
                                            <div>
                                                <div className="flex justify-between text-[11px] font-bold uppercase tracking-widest mb-3">
                                                    <span className="text-gray-400 dark:text-slate-500">30-Day Success</span>
                                                    <span className="text-gray-900 dark:text-white">
                                                        {completionRate}%
                                                    </span>
                                                </div>
                                                <div className="w-full bg-gray-50 dark:bg-slate-800 rounded-full h-3.5 overflow-hidden shadow-inner">
                                                    <div
                                                        className={`h-full rounded-full transition-all duration-700 ${completionRate >= 80 ? 'bg-emerald-500' :
                                                            completionRate >= 50 ? 'bg-blue-500' :
                                                                'bg-gray-300 dark:bg-slate-600'
                                                            }`}
                                                        style={{ width: `${completionRate}%` }}
                                                    />
                                                </div>
                                            </div>

                                            {/* Streak Badge */}
                                            {habit.streak?.current_streak > 0 && (
                                                <div className="pt-2">
                                                    <div className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-50 dark:bg-orange-500/10 text-orange-600 dark:text-orange-400 border border-orange-100 dark:border-orange-500/20 shadow-sm">
                                                        <Flame className="w-4 h-4" />
                                                        <span className="text-xs font-bold uppercase tracking-wider">
                                                            {habit.streak.current_streak} Day Streak
                                                        </span>
                                                    </div>
                                                </div>
                                            )}
                                        </div>

                                        {/* Actions */}
                                        <div className="flex gap-4 mt-8 pt-6 border-t border-gray-50 dark:border-slate-800">
                                            <Link
                                                href={route('habits.show', habit.id)}
                                                className="flex-1 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:hover:bg-slate-800 dark:hover:text-white transition-all"
                                            >
                                                <BarChart3 className="w-4 h-4" />
                                                Stats
                                            </Link>
                                            <Link
                                                href={route('habits.edit', habit.id)}
                                                className="flex-1 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm text-white transition-all shadow-sm hover:shadow-md active:scale-95"
                                                style={{
                                                    backgroundColor: habit.color,
                                                }}
                                            >
                                                <Edit className="w-4 h-4" />
                                                Edit
                                            </Link>
                                        </div>
                                    </article>
                                </div>
                            );
                        })}
                    </div>
                )}
            </div>
            {/* End of content */}
        </AppLayout>
    );
};

export default HabitsIndex;
