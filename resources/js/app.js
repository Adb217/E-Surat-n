import Alpine from 'alpinejs';
import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Underline from '@tiptap/extension-underline';
import TextAlign from '@tiptap/extension-text-align';
import Table from '@tiptap/extension-table';
import TableRow from '@tiptap/extension-table-row';
import TableHeader from '@tiptap/extension-table-header';
import TableCell from '@tiptap/extension-table-cell';
import { selectedRect } from '@tiptap/pm/tables';

window.Alpine = Alpine;

// tinggi baris tabel (px), disimpan sebagai style="height: Npx" pada <tr>
const BarisTabel = TableRow.extend({
    addAttributes() {
        return {
            ...this.parent?.(),
            rowHeight: {
                default: null,
                parseHTML: el => {
                    const m = /height:\s*(\d+)px/.exec(el.getAttribute('style') || '');
                    return m ? parseInt(m[1], 10) : null;
                },
                renderHTML: a => (a.rowHeight ? { style: `height: ${a.rowHeight}px` } : {}),
            },
        };
    },
});

// set lebar (px) untuk SELURUH kolom yang sedang dipilih kursor
function aturLebarKolom(editor, w) {
    let rect;
    try { rect = selectedRect(editor.state); } catch (e) { return false; }
    const { map, tableStart, table, left } = rect;
    const tr = editor.state.tr;
    map.cellsInRect({ left, right: left + 1, top: 0, bottom: map.height }).forEach(pos => {
        const node = table.nodeAt(pos);
        const attrs = { ...node.attrs };
        const cw = attrs.colwidth ? attrs.colwidth.slice() : new Array(attrs.colspan).fill(0);
        cw[left - map.colCount(pos)] = w;
        attrs.colwidth = cw;
        tr.setNodeMarkup(tableStart + pos, null, attrs);
    });
    editor.view.dispatch(tr);
    return true;
}

// lebar total tabel (px) = jumlah lebar kolom baris pertama; null kalau ada kolom yang masih otomatis
function lebarTabel(editor) {
    try {
        const { table } = selectedRect(editor.state);
        let total = 0;
        const baris = table.firstChild;
        for (let i = 0; i < baris.childCount; i++) {
            const cw = baris.child(i).attrs.colwidth;
            if (!cw || !cw.every(Boolean)) return null;
            total += cw.reduce((a, b) => a + b, 0);
        }
        return total;
    } catch (e) { return null; }
}

Alpine.data('richEditor', (initial = '', name = '') => {
    let editor = null; // disimpan di luar state Alpine supaya tidak dibungkus proxy

    return {
        html: initial,
        tick: 0,

        init() {
            editor = new Editor({
                element: this.$refs.el,
                extensions: [
                    StarterKit,
                    Underline,
                    TextAlign.configure({ types: ['paragraph', 'heading'] }),
                    Table.configure({ resizable: true, cellMinWidth: 40, lastColumnResizable: true }),
                    BarisTabel, TableHeader, TableCell,
                ],
                content: initial,
                editorProps: {
                    attributes: { class: 'isi min-h-28 px-3.5 py-2.5 text-sm text-gray-800 outline-none' },
                },
                onUpdate: ({ editor }) => {
                    this.html = editor.isEmpty ? '' : editor.getHTML();
                    this.$dispatch('rich-change', { name, html: this.html });
                },
                onTransaction: () => { this.tick++; },
            });
        },

        destroy() { if (editor) editor.destroy(); },

        on(a, b) { this.tick; return editor ? editor.isActive(a, b) : false; },
        get inTable() { this.tick; return editor ? editor.isActive('table') : false; },
        run(fn) { if (editor) fn(editor.chain().focus()).run(); },

        // ---- ukuran tabel ----
        get lebarKolom() {
            this.tick;
            if (!editor) return '';
            const a = editor.getAttributes('tableCell').colwidth || editor.getAttributes('tableHeader').colwidth;
            return a && a[0] ? a[0] : '';
        },
        get tinggiBaris() { this.tick; return editor ? (editor.getAttributes('tableRow').rowHeight || '') : ''; },
        get lebarTotal() { this.tick; return editor ? lebarTabel(editor) : null; },
        setLebarKolom(v) {
            const n = parseInt(v, 10);
            if (editor && n >= 30 && n <= 900) { aturLebarKolom(editor, n); editor.commands.focus(); }
        },
        setTinggiBaris(v) {
            if (!editor) return;
            const n = parseInt(v, 10);
            editor.chain().focus().updateAttributes('tableRow', { rowHeight: n >= 10 && n <= 600 ? n : null }).run();
        },
        resetUkuran() {
            if (!editor) return;
            editor.chain().focus().updateAttributes('tableRow', { rowHeight: null }).run();
            editor.chain().focus().setCellAttribute('colwidth', null).run();
        },
    };
});

Alpine.start();