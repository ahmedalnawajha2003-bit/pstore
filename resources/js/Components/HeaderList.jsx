import { Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import SvgUser from './SvgUser';

export default function HeaderList({ locale, translation }) {
    const { user } = usePage().props;
    const [open, setOpen] = useState(false);

    function logout() {
        router.post('/logout');
    }

    return (
        <div className="relative w-auto px-2 flex items-center gap-2">

            <Link
                href={user ? "#" : "/login"}
                onClick={(e) => {
                    if (user) {
                        e.preventDefault();
                        setOpen(!open);
                    }
                }}
                className="flex items-center gap-2 cursor-pointer"
            >
                {user ? user.name : translation.login}
                <SvgUser />
            </Link>

            {/* Dropdown */}
            {user && open && (
                <div className={`absolute top-20 ${locale === 'ar' ? 'left-0' : 'right-0'} bg-white border shadow-md rounded w-40 z-50`}>
                    <Link
                        href="/profile"
                        className="block px-4 py-2 hover:bg-gray-100"
                    >
                        {translation.profile}
                    </Link>

                    <button
                        onClick={logout}
                        className={`w-full ${locale === 'ar' ? 'text-right' : 'text-left'} px-4 py-2 hover:bg-red-100 text-red-600`}
                    >
                        {translation.logout}
                    </button>
                </div>
            )}
        </div>
    );
}
