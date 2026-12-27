/** Where the login mascot stands on the page: the middle of its feet and the side of its square picture. */
export type MascotPerch = { x: number; y: number; size: number };

/** The feet inside the mascot's square picture, from its top. */
export const MASCOT_FEET = 0.897;

/** The mascot from wing tip to wing tip, against its square picture. */
const WINGSPAN = 0.72;

const CARD_SIZE = 160;
const SMALLEST_SIZE = 120;

/** `schedule-board.svg` keeps room for its shadow around the window it draws. */
const BOARD = { width: 520, top: 16, right: 500, share: 0.71 };

/** The far edge of the words themselves, not of the block that holds them. */
const textRight = (element: Element): number => {
    const range = document.createRange();
    range.selectNodeContents(element);

    return Math.max(
        ...Array.from(range.getClientRects(), (rect) => rect.right),
    );
};

/** On top of the calendar window, in the room the showcase's text leaves free. */
export const boardPerch = (): MascotPerch | null => {
    const board = document.querySelector('[data-mascot="board"]');

    if (!board) {
        return null;
    }

    const rect = board.getBoundingClientRect();

    if (rect.width === 0) {
        return null;
    }

    const scale = rect.width / BOARD.width;
    const right = rect.left + BOARD.right * scale + 16;
    const texts = Array.from(
        document.querySelectorAll('[data-mascot="text"]'),
        textRight,
    );
    const room = right - Math.max(rect.left, ...texts) - 12;
    const size = Math.min(rect.width * BOARD.share, room / WINGSPAN);

    if (size < SMALLEST_SIZE) {
        return null;
    }

    return {
        x: right - (size * WINGSPAN) / 2 + window.scrollX,
        y: rect.top + BOARD.top * scale + 4 + window.scrollY,
        size,
    };
};

/** On the corner of the login card, past the page's title. */
export const cardPerch = (): MascotPerch | null => {
    const card = document.querySelector('[data-mascot="card"]');
    const title = document.querySelector('[data-testid="auth-title"]');

    if (!card || !title) {
        return null;
    }

    const rect = card.getBoundingClientRect();
    const pastTitle = textRight(title) + (CARD_SIZE * WINGSPAN) / 2 + 4;

    return {
        x: Math.max(rect.right - 12, pastTitle) + window.scrollX,
        y: rect.top + 2 + window.scrollY,
        size: CARD_SIZE,
    };
};
