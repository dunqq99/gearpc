'use client';

import { useState, useEffect } from 'react';
import { useAuth } from '@/lib/auth-context';
import Link from 'next/link';
import { formatPostDateTime } from '@/lib/wp-posts';

export default function CommentsSection({
  topicId,
  initialComments
}: {
  topicId: number;
  initialComments: any[];
}) {
  const { user, token } = useAuth();
  const [comments, setComments] = useState<any[]>(initialComments);
  const [commentContent, setCommentContent] = useState('');
  const [submitting, setSubmitting] = useState(false);

  // Trạng thái bình chọn của người dùng cục bộ: { [commentId]: 'up' | 'down' }
  const [userVotes, setUserVotes] = useState<{ [key: number]: 'up' | 'down' }>({});

  // ID của bình luận đang được trả lời (nếu có)
  const [activeReplyId, setActiveReplyId] = useState<number | null>(null);
  const [replyContent, setReplyContent] = useState('');
  const [replySubmitting, setReplySubmitting] = useState(false);

  // Trạng thái thu gọn/mở rộng câu trả lời của bình luận gốc: { [rootCommentId]: boolean }
  const [expandedCommentIds, setExpandedCommentIds] = useState<{ [key: number]: boolean }>({});

  // Giới hạn số lượng câu trả lời con hiển thị ban đầu (Mặc định hiển thị 3 câu trả lời)
  const [repliesLimit, setRepliesLimit] = useState<{ [key: number]: number }>({});

  const [errorModal, setErrorModal] = useState<{ isOpen: boolean; message: string }>({
    isOpen: false,
    message: ''
  });

  // Load trạng thái vote từ localStorage khi component render
  useEffect(() => {
    const saved = localStorage.getItem(`dellstore_comment_votes_${topicId}`);
    if (saved) {
      try {
        setUserVotes(JSON.parse(saved));
      } catch (e) {}
    }
  }, [topicId]);

  // Ghi nhận lượt xem (Views Count) khi trang load
  useEffect(() => {
    fetch(`https://cms.1tool.vn/wp-json/dellstore/v1/forums/${topicId}/view`, { method: 'POST' })
      .catch(() => {});
  }, [topicId]);

  // Hàm tạo cấu trúc cây bình luận (2 cấp: Bình luận gốc -> Các câu trả lời)
  const buildCommentTree = () => {
    const rootComments: any[] = [];
    const repliesMap: { [key: number]: any[] } = {};

    comments.forEach(comment => {
      repliesMap[comment.id] = [];
    });

    comments.forEach(comment => {
      if (comment.parent && comment.parent !== 0) {
        // Tìm bình luận gốc cao nhất (parent = 0)
        let rootParentId = comment.parent;
        let parentComment = comments.find(c => c.id === rootParentId);
        
        while (parentComment && parentComment.parent && parentComment.parent !== 0) {
          rootParentId = parentComment.parent;
          parentComment = comments.find(c => c.id === rootParentId);
        }
        
        if (repliesMap[rootParentId]) {
          repliesMap[rootParentId].push(comment);
        } else {
          rootComments.push(comment);
        }
      } else {
        rootComments.push(comment);
      }
    });

    // Sắp xếp các câu trả lời của mỗi bình luận gốc theo điểm (Up - Down) giảm dần, nếu bằng điểm thì cũ xếp trước
    rootComments.forEach(root => {
      if (repliesMap[root.id]) {
        root.replies = repliesMap[root.id].sort((a, b) => {
          const scoreA = (a.upvotes || 0) - (a.downvotes || 0);
          const scoreB = (b.upvotes || 0) - (b.downvotes || 0);
          if (scoreB !== scoreA) {
            return scoreB - scoreA;
          }
          return new Date(a.date).getTime() - new Date(b.date).getTime();
        });
      } else {
        root.replies = [];
      }
    });

    // Sắp xếp bình luận gốc theo điểm (Up - Down) giảm dần, nếu bằng điểm thì cũ xếp trước
    return rootComments.sort((a, b) => {
      const scoreA = (a.upvotes || 0) - (a.downvotes || 0);
      const scoreB = (b.upvotes || 0) - (b.downvotes || 0);
      if (scoreB !== scoreA) {
        return scoreB - scoreA;
      }
      return new Date(a.date).getTime() - new Date(b.date).getTime();
    });
  };

  const handleVote = async (commentId: number, voteType: 'up' | 'down') => {
    if (!token) {
      setErrorModal({
        isOpen: true,
        message: 'Bạn cần đăng nhập để biểu quyết bình luận.'
      });
      return;
    }

    const currentVote = userVotes[commentId];
    let apiCalls: string[] = [];
    let newUserVote: 'up' | 'down' | null = null;

    if (voteType === 'up') {
      if (currentVote === 'up') {
        apiCalls = ['unupvote'];
        newUserVote = null;
      } else if (currentVote === 'down') {
        apiCalls = ['undownvote', 'upvote'];
        newUserVote = 'up';
      } else {
        apiCalls = ['upvote'];
        newUserVote = 'up';
      }
    } else {
      if (currentVote === 'down') {
        apiCalls = ['undownvote'];
        newUserVote = null;
      } else if (currentVote === 'up') {
        apiCalls = ['unupvote', 'downvote'];
        newUserVote = 'down';
      } else {
        apiCalls = ['downvote'];
        newUserVote = 'down';
      }
    }

    try {
      let finalData: any = null;
      for (const type of apiCalls) {
        const res = await fetch(`https://cms.1tool.vn/wp-json/dellstore/v1/comments/${commentId}/vote`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({ type })
        });
        if (res.ok) {
          finalData = await res.json();
        }
      }

      if (finalData && finalData.success) {
        setComments(prev => prev.map(c => {
          if (c.id === commentId) {
            return {
              ...c,
              upvotes: finalData.upvotes,
              downvotes: finalData.downvotes
            };
          }
          return c;
        }));

        const updatedVotes = { ...userVotes };
        if (newUserVote) {
          updatedVotes[commentId] = newUserVote;
        } else {
          delete updatedVotes[commentId];
        }
        setUserVotes(updatedVotes);
        localStorage.setItem(`dellstore_comment_votes_${topicId}`, JSON.stringify(updatedVotes));
      }
    } catch (e) {
      console.error("Lỗi biểu quyết:", e);
    }
  };

  const handlePostComment = async (e: React.FormEvent, parentId: number = 0) => {
    e.preventDefault();
    if (!token) return;

    const content = parentId === 0 ? commentContent : replyContent;
    if (!content.trim()) return;

    if (parentId === 0) {
      setSubmitting(true);
    } else {
      setReplySubmitting(true);
    }

    try {
      const res = await fetch('https://cms.1tool.vn/wp-json/wp/v2/comments', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token}`
        },
        body: JSON.stringify({
          post: topicId,
          parent: parentId,
          content: content
        })
      });

      const data = await res.json();
      if (res.ok) {
        if (parentId === 0) {
          setCommentContent('');
        } else {
          setReplyContent('');
          setActiveReplyId(null);
          
          // Khi gửi câu trả lời thành công:
          // 1. Tự động mở rộng danh sách phản hồi của bình luận cha để người dùng nhìn thấy bình luận mới
          setExpandedCommentIds(prev => ({
            ...prev,
            [parentId]: true
          }));
          // 2. Tăng số lượng hiển thị lên để đảm bảo bình luận mới vừa thêm không bị ẩn do vượt quá limit 3
          setRepliesLimit(prev => ({
            ...prev,
            [parentId]: Math.max(prev[parentId] || 3, comments.filter(c => c.parent === parentId).length + 1)
          }));
        }
        setComments((prev) => [...prev, data]);
      } else {
        setErrorModal({
          isOpen: true,
          message: data.message || 'Lỗi khi gửi bình luận'
        });
      }
    } catch (err) {
      setErrorModal({
        isOpen: true,
        message: 'Không thể kết nối đến máy chủ. Vui lòng kiểm tra lại đường truyền internet.'
      });
    } finally {
      if (parentId === 0) {
        setSubmitting(false);
      } else {
        setReplySubmitting(false);
      }
    }
  };

  const commentTree = buildCommentTree();

  return (
    <div>
      {/* Danh sách bình luận */}
      <h3 className="text-xl font-bold mb-6">Thảo luận ({comments.length})</h3>

      <div className="space-y-6 mb-10">
        {commentTree.length > 0 ? (
          commentTree.map((rootComment: any) => {
            const hasReplies = rootComment.replies && rootComment.replies.length > 0;
            const isExpanded = !!expandedCommentIds[rootComment.id];
            const limit = repliesLimit[rootComment.id] || 3;
            
            // Lấy danh sách phản hồi con hiển thị dựa trên limit
            const visibleReplies = hasReplies ? rootComment.replies.slice(0, limit) : [];

            return (
              <div key={rootComment.id} className="space-y-4 animate-in fade-in duration-300">
                {/* Bình luận gốc (Thẻ bình luận có thể click để mở rộng) */}
                <div
                  onClick={(e) => {
                    // Chỉ kích hoạt đóng/mở phản hồi khi click ngoài các nút biểu quyết, trả lời, liên kết
                    const target = e.target as HTMLElement;
                    if (
                      target.closest('button') ||
                      target.closest('a') ||
                      target.closest('textarea') ||
                      target.closest('input')
                    ) {
                      return;
                    }
                    if (hasReplies) {
                      setExpandedCommentIds(prev => ({
                        ...prev,
                        [rootComment.id]: !isExpanded
                      }));
                    }
                  }}
                  className={`bg-white rounded-xl shadow-sm border p-6 flex gap-4 transition-all duration-200 ${
                    hasReplies
                      ? 'cursor-pointer hover:border-blue-100 hover:shadow-md border-gray-100'
                      : 'border-gray-100'
                  }`}
                >
                  {/* Cột bình chọn (Upvote / Downvote) */}
                  <div className="flex flex-col items-center gap-1.5 mt-1 bg-gray-50/50 p-1.5 rounded-lg border border-gray-100">
                    <button
                      onClick={() => handleVote(rootComment.id, 'up')}
                      className={`p-1 rounded hover:bg-white hover:shadow-sm active:scale-90 transition-all ${userVotes[rootComment.id] === 'up' ? 'text-orange-500' : 'text-gray-400'}`}
                      title="Đồng ý (Upvote)"
                    >
                      <svg className="w-5 h-5 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M5 15l7-7 7 7" />
                      </svg>
                    </button>
                    <span className="text-xs font-extrabold text-gray-700 min-w-[20px] text-center select-none">
                      {(rootComment.upvotes || 0) - (rootComment.downvotes || 0)}
                    </span>
                    <button
                      onClick={() => handleVote(rootComment.id, 'down')}
                      className={`p-1 rounded hover:bg-white hover:shadow-sm active:scale-90 transition-all ${userVotes[rootComment.id] === 'down' ? 'text-blue-500' : 'text-gray-400'}`}
                      title="Không đồng ý (Downvote)"
                    >
                      <svg className="w-5 h-5 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
                      </svg>
                    </button>
                  </div>

                  {/* Nội dung bình luận */}
                  <div className="flex gap-4 flex-1">
                    <div className="w-12 h-12 bg-gray-200 rounded-full flex-shrink-0 overflow-hidden">
                      <img
                        src={(rootComment.ds_avatar || rootComment.author_avatar_urls?.['48'] || '/avatar-placeholder.png').replace(/https:\/\/cms\.1tool\.vn/g, '')}
                        alt="avatar"
                        className="h-full w-full object-cover"
                      />
                    </div>
                    <div className="flex-1">
                      <div className="flex items-center gap-2 mb-2">
                        <span className="font-bold text-gray-900">{rootComment.author_name}</span>
                        <span className="text-xs text-gray-500">{formatPostDateTime(rootComment.date)}</span>
                      </div>
                      <div
                        className="text-gray-800 prose max-w-none text-sm"
                        dangerouslySetInnerHTML={{ __html: rootComment.content?.rendered || '' }}
                      />
                      
                      {/* Cột điều khiển trả lời */}
                      <div className="flex items-center gap-4 mt-3">
                        {user && (
                          <button
                            onClick={() => {
                              // Nhấn Trả lời chỉ hiện ra box nhập thôi (không tự động hiện phản hồi)
                              setActiveReplyId(rootComment.id);
                              setReplyContent('');
                            }}
                            className="text-xs text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1 transition"
                          >
                            <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                              <path strokeLinecap="round" strokeLinejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                            </svg>
                            <span>Trả lời</span>
                            {hasReplies && (
                              <span className="ml-1 bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded-full text-[10px] font-bold">
                                {rootComment.replies.length}
                              </span>
                            )}
                          </button>
                        )}
                      </div>
                    </div>
                  </div>
                </div>

                {/* Danh sách câu trả lời con (Hiển thị khi thẻ được mở rộng) */}
                {hasReplies && isExpanded && (
                  <div className="pl-6 md:pl-12 ml-6 md:ml-8 border-l-2 border-gray-100 space-y-4">
                    <div className="space-y-4">
                      {visibleReplies.map((reply: any) => {
                        const parentComment = comments.find(c => c.id === reply.parent);
                        const parentAuthorName = parentComment ? parentComment.author_name : '';

                        return (
                          <div key={reply.id} className="bg-gray-50/70 rounded-xl p-5 flex gap-4 border border-gray-100/55 animate-in fade-in duration-200">
                            {/* Cột bình chọn con */}
                            <div className="flex flex-col items-center gap-1 mt-0.5 bg-white p-1 rounded-md border border-gray-100/80">
                              <button
                                onClick={() => handleVote(reply.id, 'up')}
                                className={`p-0.5 rounded active:scale-90 transition-all ${userVotes[reply.id] === 'up' ? 'text-orange-500' : 'text-gray-400'}`}
                                title="Đồng ý"
                              >
                                <svg className="w-4 h-4 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path strokeLinecap="round" strokeLinejoin="round" d="M5 15l7-7 7 7" />
                                </svg>
                              </button>
                              <span className="text-[10px] font-extrabold text-gray-600 min-w-[14px] text-center select-none leading-none">
                                {(reply.upvotes || 0) - (reply.downvotes || 0)}
                              </span>
                              <button
                                onClick={() => handleVote(reply.id, 'down')}
                                className={`p-0.5 rounded active:scale-90 transition-all ${userVotes[reply.id] === 'down' ? 'text-blue-500' : 'text-gray-400'}`}
                                title="Không đồng ý"
                              >
                                <svg className="w-4 h-4 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                              </button>
                            </div>

                            {/* Nội dung bình luận con */}
                            <div className="flex gap-4 flex-1">
                              <div className="w-10 h-10 bg-gray-200 rounded-full flex-shrink-0 overflow-hidden">
                                <img
                                  src={(reply.ds_avatar || reply.author_avatar_urls?.['48'] || '/avatar-placeholder.png').replace(/https:\/\/cms\.1tool\.vn/g, '')}
                                  alt="avatar"
                                  className="h-full w-full object-cover"
                                />
                              </div>
                              <div className="flex-1">
                                <div className="flex items-center gap-2 mb-2">
                                  <span className="font-bold text-gray-955 text-sm">{reply.author_name}</span>
                                  <span className="text-xs text-gray-500">{formatPostDateTime(reply.date)}</span>
                                </div>
                                
                                <div className="text-gray-800 text-sm prose max-w-none">
                                  {reply.parent !== rootComment.id && parentAuthorName && (
                                    <span className="text-blue-600 font-semibold mr-1.5">@{parentAuthorName}</span>
                                  )}
                                  <span dangerouslySetInnerHTML={{ __html: reply.content?.rendered || '' }} />
                                </div>

                                {/* Nút trả lời con */}
                                {user && (
                                  <button
                                    onClick={() => {
                                      setActiveReplyId(reply.id);
                                      setReplyContent('');
                                    }}
                                    className="text-xs text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1 mt-2 transition"
                                  >
                                    <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                      <path strokeLinecap="round" strokeLinejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                    </svg>
                                    Trả lời
                                  </button>
                                )}
                              </div>
                            </div>
                          </div>
                        );
                      })}
                    </div>

                    {/* Nút Xem thêm câu trả lời */}
                    {rootComment.replies.length > limit && (
                      <button
                        type="button"
                        onClick={() => setRepliesLimit(prev => ({
                          ...prev,
                          [rootComment.id]: (prev[rootComment.id] || 3) + 5
                        }))}
                        className="w-full py-2 bg-gray-50 hover:bg-gray-100 border border-dashed border-gray-200 rounded-xl text-xs font-bold text-blue-600 text-center transition block shadow-sm"
                      >
                        Xem thêm câu trả lời... ({rootComment.replies.length - limit})
                      </button>
                    )}
                  </div>
                )}

                {/* Form trả lời */}
                {activeReplyId !== null && (
                  (activeReplyId === rootComment.id || rootComment.replies.some((r: any) => r.id === activeReplyId)) && (
                    <div className="pl-6 md:pl-12 ml-6 md:ml-8 mt-2 animate-in fade-in slide-in-from-top-2 duration-200">
                      <form
                        onSubmit={(e) => handlePostComment(e, activeReplyId)}
                        className="bg-white rounded-xl border border-blue-100 p-4 shadow-sm"
                      >
                        <div className="text-xs text-gray-500 mb-2 flex items-center gap-1.5">
                          <span>Đang trả lời bình luận của <strong>{comments.find(c => c.id === activeReplyId)?.author_name}</strong></span>
                          <button
                            type="button"
                            onClick={() => setActiveReplyId(null)}
                            className="text-red-500 hover:underline font-semibold"
                          >
                            (Hủy)
                          </button>
                        </div>
                        <textarea
                          className="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-base mb-3"
                          rows={3}
                          placeholder="Nhập nội dung trả lời..."
                          value={replyContent}
                          onChange={(e) => setReplyContent(e.target.value)}
                          required
                        />
                        <div className="flex gap-2">
                          <button
                            type="submit"
                            disabled={replySubmitting || !replyContent.trim()}
                            className="bg-blue-600 text-white font-bold text-xs py-2 px-4 rounded-lg hover:bg-blue-700 disabled:opacity-50 transition"
                          >
                            {replySubmitting ? 'Đang gửi...' : 'Gửi câu trả lời'}
                          </button>
                          <button
                            type="button"
                            onClick={() => setActiveReplyId(null)}
                            className="bg-gray-100 text-gray-700 font-bold text-xs py-2 px-4 rounded-lg hover:bg-gray-200 transition"
                          >
                            Hủy
                          </button>
                        </div>
                      </form>
                    </div>
                  )
                )}
              </div>
            );
          })
        ) : (
          <div className="text-gray-500 italic">Chưa có bình luận nào. Hãy là người đầu tiên bình luận!</div>
        )}
      </div>

      {/* Form bình luận gốc */}
      <div className="bg-gray-50 rounded-xl border border-gray-200 p-6">
        <h4 className="font-bold text-lg mb-4">Viết bình luận mới</h4>
        
        {!user ? (
          <div className="text-center p-6 bg-white rounded-lg border border-gray-200">
            <p className="text-gray-600 mb-4">Bạn cần đăng nhập để tham gia thảo luận.</p>
            <Link
              href="/dang-nhap"
              className="inline-block bg-blue-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-700 transition"
            >
              Đăng nhập ngay
            </Link>
          </div>
        ) : (
          <form onSubmit={(e) => handlePostComment(e, 0)}>
            <textarea
              className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-base mb-4"
              rows={4}
              placeholder="Bạn nghĩ gì về chủ đề này?"
              value={commentContent}
              onChange={(e) => setCommentContent(e.target.value)}
              required
            />
            <button
              type="submit"
              disabled={submitting || !commentContent.trim()}
              className="bg-blue-600 text-white font-bold py-2.5 px-6 rounded-lg hover:bg-blue-700 disabled:opacity-50 transition"
            >
              {submitting ? 'Đang gửi...' : 'Gửi bình luận'}
            </button>
          </form>
        )}
      </div>

      {/* Custom Alert Modal */}
      {errorModal.isOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-opacity duration-300">
          <div className="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100 transform scale-100 transition-all duration-300 animate-in fade-in zoom-in-95 duration-200">
            <div className="flex items-center justify-center w-12 h-12 rounded-full bg-red-100 text-red-600 mb-4 mx-auto">
              <svg className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                <path strokeLinecap="round" strokeLinejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <h3 className="text-lg font-bold text-gray-900 text-center mb-2">Không thể gửi bình luận</h3>
            <p className="text-gray-600 text-sm text-center mb-6 leading-relaxed" dangerouslySetInnerHTML={{ __html: errorModal.message }} />
            <button
              onClick={() => setErrorModal({ isOpen: false, message: '' })}
              className="w-full bg-red-600 text-white font-bold py-2.5 px-4 rounded-xl hover:bg-red-700 active:scale-95 transition-all duration-150 shadow-md shadow-red-200"
            >
              Đóng
            </button>
          </div>
        </div>
      )}
    </div>
  );
}
