import { useState } from "react";
import PageLayout from "../../components/PageLayout";

const CATEGORIES = [
    "All Lessons",
    "Grade 1",
    "Grade 2",
    "Grade 3",
    "Grade 4",
    "Grade 5",
];

const ToTPrimaryPage = () => {
    const [searchQuery, setSearchQuery] = useState("");
    const [selectedCategory, setSelectedCategory] = useState("All Lessons");

    function handleSearch(e) {
        e.preventDefault();
        // Trigger your search or filter logic here
    }

    return (
        <PageLayout
            title="Primary School Video Lessons"
            breadcrumbItems={["ToT", "Primary"]}
        >
            <div className=" px-2 md:px-10 lg:px-42 xl:px-52 py-5 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {/* Left Sidebar Card */}
                <aside className="lg:col-span-5 xl:col-span-4 2xl:col-span-3 bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-gray-100 p-6">
                    {/* Search Input Group */}
                    <form
                        onSubmit={handleSearch}
                        className="flex items-stretch rounded-lg shadow-sm border border-gray-200 overflow-hidden focus-within:border-green-700 focus-within:ring-2 focus-within:ring-green-700/20 transition-all"
                    >
                        <input
                            type="text"
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            placeholder="Search for courses..."
                            aria-label="Search for courses"
                            className="w-full px-4 py-3 text-sm text-gray-700 placeholder-gray-400 bg-white focus:outline-none"
                        />
                        <button
                            type="submit"
                            aria-label="Search"
                            className="px-4 bg-green-700 hover:bg-green-800 active:bg-green-900 text-white flex items-center justify-center transition-colors cursor-pointer shrink-0"
                        >
                            {/* Magnifying Glass SVG */}
                            <svg
                                className="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                    strokeWidth={2}
                                    d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"
                                />
                            </svg>
                        </button>
                    </form>

                    {/* Categories Section */}
                    <div className="mt-7">
                        <h2 className="text-lg font-bold text-gray-800 mb-3">
                            Categories
                        </h2>
                        <ul className="space-y-1.5">
                            {CATEGORIES.map((category) => {
                                const isActive = selectedCategory === category;

                                return (
                                    <li key={category}>
                                        <button
                                            type="button"
                                            onClick={() => setSelectedCategory(category)}
                                            className={`w-full text-left px-3 py-2 rounded-lg text-sm font-medium transition-colors cursor-pointer ${
                                                isActive
                                                    ? "bg-green-700 text-white"
                                                    : "text-gray-600 hover:bg-green-50 hover:text-green-700"
                                            }`}
                                        >
                                            {category}
                                        </button>
                                    </li>
                                );
                            })}
                        </ul>
                    </div>
                </aside>

                {/* Right Main Content */}
                <main className="lg:col-span-7 xl:col-span-8 2xl:col-span-9">
                    <h2 className="text-2xl font-bold text-gray-800 mb-6">
                        Courses
                    </h2>

                    {/* Lesson cards grid goes here */}
                    <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        <div className="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-gray-500 text-sm">
                            Showing: <span className="font-semibold text-green-700">{selectedCategory}</span>
                            {searchQuery && (
                                <> — matching &ldquo;{searchQuery}&rdquo;</>
                            )}
                        </div>
                    </div>
                </main>
            </div>
        </PageLayout>
    );
};

export default ToTPrimaryPage;