/* prettier-ignore */
import {
createInertiaApp
} from '@inertiajs/react';
import createServer from '@inertiajs/react/server';
import ReactDOMServer from 'react-dom/server';

createServer((page) =>
    createInertiaApp({
        page,
        render: ReactDOMServer.renderToString,
        resolve: (name) => {
            const pages = import.meta.glob(['./pages/**/*.tsx', '../../Modules/*/resources/js/pages/**/*.tsx'], {
                eager: true,
            });

            if (name.includes('::')) {
                const [module, page] = name.split('::');
                return pages[`../../Modules/${module}/resources/js/pages/${page}.tsx`];
            }

            return pages[`./pages/${name}.tsx`];
        },
        // prettier-ignore
        setup: ({ App, props }) => <App {...props} />,
    }),
);
