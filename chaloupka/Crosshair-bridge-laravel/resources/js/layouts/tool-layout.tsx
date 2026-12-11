import type { ReactNode } from 'react';
import { ToolHeader } from '@/components/bridge/tool-header';
import type { ToolId } from '@/components/bridge/tool-header';

/**
 * Page frame of the two tools, with the original app's colors and fonts.
 * The tools work without an account, so this layout has no sidebar.
 */
export default function ToolLayout({
    tool,
    children,
}: {
    tool: ToolId;
    children: ReactNode;
}) {
    return (
        <div className="cb-tool min-h-screen bg-cb-bg font-cb-body text-[15px] leading-normal text-cb-ink">
            <div className="mx-auto max-w-[1180px] px-4 pt-7 pb-12">
                <ToolHeader tool={tool} />
                {children}
            </div>
        </div>
    );
}
