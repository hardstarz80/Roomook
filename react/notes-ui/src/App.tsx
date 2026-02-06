import React, { useEffect, useMemo, useState } from 'react'

type Note = {
  ID: number
  TITLE: string
  CONTENT: string
  CREATED_AT?: string
  UPDATED_AT?: string
}

async function api<T>(url: string, opts?: RequestInit): Promise<T> {
  const res = await fetch(url, {
    headers: { 'Content-Type': 'application/json', ...(opts?.headers || {}) },
    ...opts,
  })
  const data = await res.json()
  return data as T
}

export default function App() {
  const [notes, setNotes] = useState<Note[]>([])
  const [activeId, setActiveId] = useState<number | null>(null)
  const [title, setTitle] = useState('')
  const [content, setContent] = useState('')
  const [err, setErr] = useState<Record<string, string>>({})
  const [busy, setBusy] = useState(false)

  const active = useMemo(() => notes.find(n => n.ID === activeId) || null, [notes, activeId])

  async function load() {
    const list = await api<Note[]>('/api/notes')
    setNotes(list)
    if (list.length && activeId === null) setActiveId(list[0].ID)
  }

  useEffect(() => { load().catch(console.error) }, [])

  useEffect(() => {
    if (!active) return
    setTitle(active.TITLE)
    setContent(active.CONTENT)
    setErr({})
  }, [activeId])

  function newNote() {
    setActiveId(null)
    setTitle('')
    setContent('')
    setErr({})
  }

  function parseValidation(resp: any): Record<string, string> {
    const out: Record<string, string> = {}
    if (resp?.status === 'error' && Array.isArray(resp?.errors)) {
      for (const item of resp.errors) {
        if (item?.code === 'VALIDATION' && item?.customData) {
          for (const k of Object.keys(item.customData)) out[k] = String(item.customData[k])
        }
      }
    }
    return out
  }

  async function save() {
    setBusy(true)
    setErr({})
    try {
      const payload = JSON.stringify({ title, content })
      if (activeId === null) {
        const created = await api<any>('/api/notes', { method: 'POST', body: payload })
        if (created?.status === 'error') { setErr(parseValidation(created)); return }
      } else {
        const updated = await api<any>(`/api/notes/${activeId}`, { method: 'PUT', body: payload })
        if (updated?.status === 'error') { setErr(parseValidation(updated)); return }
      }
      await load()
    } finally {
      setBusy(false)
    }
  }

  async function remove() {
    if (activeId === null) return
    if (!confirm('Delete this note?')) return
    setBusy(true)
    try {
      await api<any>(`/api/notes/${activeId}`, { method: 'DELETE' })
      setActiveId(null)
      await load()
    } finally {
      setBusy(false)
    }
  }

  return (
    <div className="grid">
      <div className="card">
        <div className="row" style={{ justifyContent: 'space-between' }}>
          <strong>Notes</strong>
          <button onClick={newNote}>New</button>
        </div>
        <div className="list" style={{ marginTop: 12 }}>
          {notes.map(n => (
            <div
              key={n.ID}
              className={'item ' + (n.ID === activeId ? 'active' : '')}
              onClick={() => setActiveId(n.ID)}
            >
              <div><strong>{n.TITLE || '(no title)'}</strong></div>
              <div className="muted">{String(n.CONTENT || '').slice(0, 60)}</div>
            </div>
          ))}
          {!notes.length && <div className="muted">No notes yet.</div>}
        </div>
      </div>

      <div className="card">
        <div className="row" style={{ justifyContent: 'space-between' }}>
          <strong>{activeId === null ? 'Create note' : `Edit note #${activeId}`}</strong>
          <div className="row">
            <button className="primary" onClick={save} disabled={busy}>Save</button>
            <button className="danger" onClick={remove} disabled={busy || activeId === null}>Delete</button>
          </div>
        </div>

        <div className="col" style={{ marginTop: 12 }}>
          <label className="col">
            <span className="muted">Title</span>
            <input value={title} onChange={e => setTitle(e.target.value)} />
            {err.title && <div className="error">title: {err.title}</div>}
          </label>

          <label className="col">
            <span className="muted">Content</span>
            <textarea value={content} onChange={e => setContent(e.target.value)} />
            {err.content && <div className="error">content: {err.content}</div>}
          </label>
        </div>
      </div>
    </div>
  )
}
